<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * أسماء علَم شائعة في الأردن (ذكور)، وفق ترتيب الأسماء الأولى الشائعة في السجلات المدنية.
     *
     * @var list<string>
     */
    private const JORDANIAN_MALE_GIVEN = [
        'Mohammad', 'Ahmad', 'Omar', 'Mahmoud', 'Ali', 'Khaled', 'Hussein', 'Abdullah',
        'Yousef', 'Anas', 'Hamza', 'Yazan', 'Khalid', 'Mustafa', 'Tariq', 'Laith',
        'Bilal', 'Osama', 'Rakan', 'Moath', 'Ibrahim', 'Maen', 'Zaid', 'Saleh',
    ];

    /**
     * أسماء علَم شائعة في الأردن (إناث).
     *
     * @var list<string>
     */
    private const JORDANIAN_FEMALE_GIVEN = [
        'Fatima', 'Mariam', 'Sarah', 'Lina', 'Nour', 'Rana', 'Hiba', 'Dana',
        'Yasmin', 'Reem', 'Mai', 'Tamara', 'Rania', 'Dina', 'Layan', 'Jana',
        'Aya', 'Hala', 'Salma', 'Iman', 'Alaa', 'Rawan', 'Sara', 'Maha',
    ];

    /**
     * ألقاب شائعة في الأردن (صيغة لاتينية آمنة لاسم المستخدم).
     *
     * @var list<string>
     */
    private const JORDANIAN_FAMILY_LATIN = [
        'Saleh', 'Khatib', 'Tarawneh', 'Najjar', 'Khalil', 'Obeidat', 'Rawashdeh',
        'Mashaba', 'Adwan', 'Ababneh', 'Khawaldeh', 'Masri', 'Nabulsi', 'Jarrar',
        'Haddadin', 'Sabbagh', 'Majali', 'Abbadi', 'Muasher', 'Qudah', 'Mansour',
        'Jaber', 'Awad', 'Shehadeh', 'Zureikat', 'Dajani', 'Kurdi', 'Aljarrah', 'Eyad',
    ];

    /**
     * نبذات شخصية عربية مختصرة لملفات المتطوعين.
     *
     * @var list<string>
     */
    private const ARABIC_BIOS = [
        'متطوع نشيط أسعى للمساهمة في تحسين المجتمع من خلال المبادرات البيئية والاجتماعية.',
        'أؤمن بقوة التطوع في صنع التغيير؛ أشارك في حملات نظافة البيئة ودعم الأسر المحتاجة.',
        'طالبة جامعية مهتمة بالعمل التطوعي في مجالات التعليم ودعم ذوي الاحتياجات الخاصة.',
        'أعمل في مجال التقنية وأوظّف وقت فراغي في مبادرات تطوعية رقمية وميدانية.',
        'أحب الطبيعة وأشارك بانتظام في حملات التشجير وتنظيف الأودية والمحميات الطبيعية.',
        'معلمة متقاعدة أتطوع في تعليم الكبار وتنظيم ورش قراءة للأطفال في الأحياء الشعبية.',
        'شاب من عمّان أهتم بدعم المشاريع الصغيرة وتمكين الشباب من خلال الإرشاد المهني.',
        'أشارك في الفعاليات الخيرية وتوزيع المساعدات الغذائية على الأسر في المناسبات والأعياد.',
        'رياضية متطوعة أدرّب أطفال الأحياء على ألعاب جماعية آمنة خلال فترات العطل المدرسية.',
        'مهندس يتطوع في صيانة المرافق العامة وترميم أثاث المدارس الحكومية بالتنسيق مع البلدية.',
        'ناشطة بيئية من إربد أهتم بتوعية الطلاب بأهمية إعادة التدوير وترشيد استهلاك الماء.',
        'أتطوع في زيارة دور رعاية المسنين وتقديم الدعم المعنوي والأنشطة الترفيهية لساكنيها.',
        'خرّيج إدارة أعمال أساعد في تنظيم فعاليات جمع التبرعات وتوثيق الإيصالات بشفافية.',
        'أحرص على المشاركة في المبادرات التي تدعم المرأة الريفية وتعزيز دخلها من المشاريع الصغيرة.',
        'طبيب شاب أشارك في أيام طبية مجانية وتوعية صحية في المناطق ذات الكثافة السكانية.',
        'أتطوع في تدريس اللغة الإنجليزية لأطفال ذوي الدخل المحدود في مراكز المجتمع المحلي.',
        'من الكرك، أنشط في توثيق التراث الشعبي ورواية قصص الأجداد لحفظ الذاكرة الجماعية.',
        'مصوّرة متطوعة أوثّق فعاليات المبادرات بموافقة المشاركين لدعم التغطية الإعلامية.',
        'أهتم بتعليم مهارات الإسعافات الأولية للشباب ضمن دورات قصيرة في الأماكن العامة.',
        'ناشط اجتماعي من الزرقاء أعمل على ربط المتطوعين بالمبادرات المناسبة لاهتماماتهم ومهاراتهم.',
    ];

    private static int $jordanianUsernameSeq = 0;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cities = ['amman', 'zarqa', 'irbid', 'aqaba', 'madaba', 'alblat', 'mafraq', 'jerash', 'ajloun', 'karak', 'tafilah', 'maan'];

        $seq = self::$jordanianUsernameSeq++;
        $isMale = $seq % 2 === 0;
        $givenPool = $isMale ? self::JORDANIAN_MALE_GIVEN : self::JORDANIAN_FEMALE_GIVEN;
        $given = $givenPool[$seq % count($givenPool)];
        $family = self::JORDANIAN_FAMILY_LATIN[intdiv($seq, count($givenPool)) % count(self::JORDANIAN_FAMILY_LATIN)];
        $givenSlug = strtolower((string) preg_replace('/[^a-zA-Z]/', '', $given));
        $familySlug = strtolower((string) preg_replace('/[^a-zA-Z]/', '', $family));
        $suffix = (string) $seq;
        $stem = "{$givenSlug}_{$familySlug}";
        $maxStem = max(1, 30 - strlen($suffix) - 1);
        if (strlen($stem) > $maxStem) {
            $stem = substr($stem, 0, $maxStem);
        }
        $username = $stem.'_'.$suffix;

        $bio = fake()->optional(0.7)->randomElement(self::ARABIC_BIOS);

        return [
            'username' => $username,
            'password' => Hash::make('password'),
            'birthdate' => fake()->dateTimeBetween('-40 years', '-18 years')->format('Y-m-d'),
            'city' => fake()->randomElement($cities),
            'gender' => $isMale ? 'male' : 'female',
            'phone' => fake()->numerify('07########'),
            'bio' => $bio,
            'image' => null,
            'points' => fake()->numberBetween(300, 2200),
            'role' => 'user',
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function withPoints(int $points): static
    {
        return $this->state(fn (array $attributes) => [
            'points' => $points,
        ]);
    }
}
