<?php

namespace App\Http\Controllers;

use App\Concerns\ProfileValidationRules;
use App\Models\Initiative;
use App\Models\Participation;
use App\Models\User;
use App\Models\UserLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    use ProfileValidationRules;

    public function show(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        return redirect()->route('users.show', $user->username);
    }

    public function showUser(string $username): Response
    {
        $profileUser = User::query()
            ->where('username', $username)
            ->withCount(['createdInitiatives', 'participations'])
            ->with('links')
            ->firstOrFail();

        $viewerId = Auth::id();

        $createdInitiatives = Initiative::query()
            ->where('created_by', $profileUser->id)
            ->where('status', 'approved')
            ->withCount('participations')
            ->with('creator:id,username,image')
            ->orderByDesc('starts_at')
            ->limit(40)
            ->get();

        $joinedParticipations = Participation::query()
            ->where('user_id', $profileUser->id)
            ->whereHas('initiative', fn ($q) => $q->where('status', 'approved'))
            ->with(['initiative' => fn ($q) => $q->withCount('participations')->with('creator:id,username,image')])
            ->orderByDesc('created_at')
            ->limit(40)
            ->get();

        $initiativeIdsForViewerLookup = $createdInitiatives->pluck('id')
            ->merge($joinedParticipations->pluck('initiative_id'))
            ->unique()
            ->values();

        $viewerJoinedIds = [];
        if ($viewerId !== null && $initiativeIdsForViewerLookup->isNotEmpty()) {
            $viewerJoinedIds = array_flip(
                Participation::query()
                    ->where('user_id', $viewerId)
                    ->whereIn('initiative_id', $initiativeIdsForViewerLookup->all())
                    ->pluck('initiative_id')
                    ->all()
            );
        }

        $createdSummaries = $createdInitiatives
            ->map(fn (Initiative $initiative): array => $this->formatInitiativeForProfile(
                $initiative,
                isset($viewerJoinedIds[$initiative->id]),
            ))
            ->values()
            ->all();

        $joinedSummaries = $joinedParticipations
            ->filter(fn (Participation $p): bool => $p->initiative !== null)
            ->map(fn (Participation $p): array => $this->formatInitiativeForProfile(
                $p->initiative,
                isset($viewerJoinedIds[$p->initiative->id]),
            ))
            ->values()
            ->all();

        return Inertia::render('profile', [
            'profileUser' => $this->formatUser($profileUser),
            'isOwn' => Auth::check() && Auth::id() === $profileUser->id,
            'createdInitiatives' => $createdSummaries,
            'joinedInitiatives' => $joinedSummaries,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'bio' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'birthdate' => [
                'nullable',
                'date',
                'before_or_equal:'.now()->subYears(18)->toDateString(),
                'after_or_equal:'.now()->subYears(30)->toDateString(),
            ],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9][0-9\-\s]{5,17}$/'],
        ]);

        $user->fill($validated)->save();

        return back()->with('success', 'تم تحديث ملفك الشخصي بنجاح.');
    }

    public function updateLinks(Request $request): RedirectResponse
    {
        $usernameRule = ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_.\-]+$/'];

        $request->validate([
            'linkedin' => $usernameRule,
            'youtube' => $usernameRule,
            'facebook' => $usernameRule,
            'github' => $usernameRule,
        ]);

        /** @var User $user */
        $user = Auth::user();

        foreach (UserLink::PLATFORMS as $platform) {
            $handle = trim((string) $request->input($platform, ''));

            if (filled($handle)) {
                $user->links()->updateOrCreate(
                    ['platform' => $platform],
                    ['url' => $handle],
                );
            } else {
                $user->links()->where('platform', $platform)->delete();
            }
        }

        return back()->with('success', 'تم تحديث روابطك بنجاح.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:8192', 'mimes:jpeg,jpg,png,gif,webp'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (filled($user->image) && ! str_starts_with($user->image, 'http') && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->image = $path;
        $user->save();

        return back()->with('success', 'تم تحديث صورتك الشخصية بنجاح.');
    }

    public function updateCover(Request $request): RedirectResponse
    {
        $request->validate([
            'cover' => ['required', 'image', 'max:8192', 'mimes:jpeg,jpg,png,gif,webp'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (filled($user->cover_image) && ! str_starts_with($user->cover_image, 'http') && Storage::disk('public')->exists($user->cover_image)) {
            Storage::disk('public')->delete($user->cover_image);
        }

        $path = $request->file('cover')->store('covers', 'public');
        $user->cover_image = $path;
        $user->save();

        return back()->with('success', 'تم تحديث صورة الغلاف بنجاح.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->string('password')->value()),
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUser(User $user): array
    {
        /** @var array<string, string> $linksMap */
        $linksMap = $user->links
            ->pluck('url', 'platform')
            ->all();

        return [
            'id' => $user->id,
            'username' => $user->username,
            'bio' => $user->bio,
            'avatar_url' => $user->avatar_url,
            'cover_url' => $user->cover_url,
            'city' => $user->city,
            'gender' => $user->gender,
            'birthdate' => $user->birthdate?->toDateString(),
            'phone' => $user->phone,
            'points' => $user->points,
            'created_at' => $user->created_at->toIso8601String(),
            'created_initiatives_count' => $user->created_initiatives_count ?? 0,
            'participations_count' => $user->participations_count ?? 0,
            'links' => $linksMap,
        ];
    }

    /**
     * Matches the initiative payload shape used on صفحة المبادرات للقوائم.
     *
     * @return array{id: int, name: string, starts_at: string|null, city: string|null, latitude: float|null, longitude: float|null, description: string|null, min_participants: int|null, max_participants: int|null, participants_count: int, creator_username: string|null, creator_avatar_url: string|null, target_gender: string|null, min_age: int|null, reviews_count: int, reviews_average: float|null, creation_points: int, is_joined: bool}
     */
    private function formatInitiativeForProfile(Initiative $initiative, bool $isJoined): array
    {
        return [
            'id' => $initiative->id,
            'name' => $initiative->name,
            'starts_at' => $initiative->starts_at?->toIso8601String(),
            'city' => $initiative->city,
            'latitude' => $initiative->latitude,
            'longitude' => $initiative->longitude,
            'description' => $initiative->description,
            'min_participants' => $initiative->min_participants,
            'max_participants' => $initiative->max_participants,
            'participants_count' => $initiative->participations_count ?? 0,
            'creator_username' => $initiative->creator?->username,
            'creator_avatar_url' => $initiative->creator?->avatar_url,
            'target_gender' => $initiative->target_gender,
            'min_age' => $initiative->min_age,
            'reviews_count' => (int) $initiative->reviews_count,
            'reviews_average' => $initiative->reviews_average !== null
                ? round((float) $initiative->reviews_average, 1)
                : null,
            'creation_points' => $initiative->creation_points,
            'is_joined' => $isJoined,
        ];
    }
}
