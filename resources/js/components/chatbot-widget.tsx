import { MessageCircle, Send, X } from 'lucide-react';
import type { FormEvent } from 'react';
import { useEffect, useMemo, useState } from 'react';
import { respond } from '@/actions/App/Http/Controllers/ChatbotController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';

type ChatMessage = {
    role: 'user' | 'assistant';
    content: string;
};

const WELCOME_MESSAGE =
    'أهلًا! أنا مساعد "همة" للأردن. بقدر أساعدك تختار مبادرة مناسبة وتبدأ بخطوة واضحة.';

/** يُحدَّث عند تغيير تجربة التلميح حتى يعاد عرضها مرة واحدة للجميع */
const CHATBOT_SPOTLIGHT_STORAGE_KEY = 'himma.chatbot.spotlight.dismissed.v2';

export function ChatbotWidget() {
    const [open, setOpen] = useState(false);
    const [showSpotlight, setShowSpotlight] = useState(false);
    const [message, setMessage] = useState('');
    const [isLoading, setIsLoading] = useState(false);
    const [messages, setMessages] = useState<ChatMessage[]>([
        { role: 'assistant', content: WELCOME_MESSAGE },
    ]);

    const canSend = useMemo(
        () => message.trim().length > 0 && !isLoading,
        [message, isLoading],
    );

    useEffect(() => {
        try {
            if (
                window.localStorage.getItem(CHATBOT_SPOTLIGHT_STORAGE_KEY) ===
                '1'
            ) {
                return;
            }
        } catch {
            return;
        }

        setShowSpotlight(true);
    }, []);

    function dismissSpotlight(): void {
        try {
            window.localStorage.setItem(CHATBOT_SPOTLIGHT_STORAGE_KEY, '1');
        } catch {
            /* وضع التصفح الخاص أو تعطيل التخزين */
        }

        setShowSpotlight(false);
    }

    async function handleSubmit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();

        const userText = message.trim();

        if (userText.length === 0 || isLoading) {
            return;
        }

        setMessage('');
        setIsLoading(true);
        setMessages((prev) => [...prev, { role: 'user', content: userText }]);

        try {
            const response = await fetch(respond().url, {
                method: respond().method.toUpperCase(),
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                credentials: 'same-origin',
                body: JSON.stringify({ message: userText }),
            });

            const data = (await response.json()) as
                | { reply?: string; message?: string }
                | undefined;

            if (!response.ok) {
                throw new Error(data?.message ?? 'تعذر معالجة الرسالة.');
            }

            setMessages((prev) => [
                ...prev,
                {
                    role: 'assistant',
                    content: data?.reply ?? 'تم استلام رسالتك، جرب مرة ثانية.',
                },
            ]);
        } catch (error) {
            const fallback =
                error instanceof Error
                    ? error.message
                    : 'حدث خطأ غير متوقع. حاول لاحقًا.';

            setMessages((prev) => [
                ...prev,
                {
                    role: 'assistant',
                    content: fallback,
                },
            ]);
        } finally {
            setIsLoading(false);
        }
    }

    return (
        <>
            {showSpotlight ? (
                <button
                    type="button"
                    className="fixed inset-0 z-40 cursor-pointer border-0 bg-black/45 backdrop-blur-[3px] duration-300 motion-safe:animate-in motion-safe:fade-in motion-reduce:animate-none motion-reduce:backdrop-blur-none"
                    onClick={dismissSpotlight}
                    aria-label="متابعة التصفح وإخفاء التلميح"
                />
            ) : null}
            <div className="fixed bottom-5 left-5 z-50 sm:bottom-6 sm:left-6">
                {open ? (
                    <div className="flex h-[min(32rem,calc(100vh-5rem))] w-[min(23rem,calc(100vw-2.5rem))] flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-2xl sm:h-[34rem] sm:w-96">
                        <div className="flex items-center justify-between border-b border-border bg-primary/10 px-4 py-3.5 sm:px-5 sm:py-4">
                            <div>
                                <p className="text-base font-bold text-foreground">
                                    مساعد همة
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    الأردن · 18-30 · مبادرات اجتماعية
                                </p>
                            </div>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                className="size-10 shrink-0"
                                onClick={() => setOpen(false)}
                                aria-label="إغلاق المحادثة"
                            >
                                <X className="size-5" />
                            </Button>
                        </div>

                        <div className="flex-1 space-y-3.5 overflow-y-auto bg-background p-4">
                            {messages.map((item, index) => (
                                <div
                                    key={`${item.role}-${index}`}
                                    className={`max-w-[88%] rounded-xl px-3.5 py-2.5 text-base leading-relaxed ${
                                        item.role === 'user'
                                            ? 'mr-auto bg-primary text-primary-foreground'
                                            : 'bg-muted text-foreground'
                                    }`}
                                >
                                    {item.content}
                                </div>
                            ))}
                            {isLoading ? (
                                <div className="max-w-[88%] rounded-xl bg-muted px-3.5 py-2.5 text-base text-muted-foreground">
                                    جاري التفكير...
                                </div>
                            ) : null}
                        </div>

                        <form
                            onSubmit={handleSubmit}
                            className="flex items-center gap-2.5 border-t border-border p-4 sm:gap-3"
                        >
                            <Input
                                value={message}
                                onChange={(event) =>
                                    setMessage(event.target.value)
                                }
                                placeholder="اكتب سؤالك عن المبادرات..."
                                maxLength={1000}
                                className="h-11 min-w-0 flex-1 text-base"
                            />
                            <Button
                                type="submit"
                                size="icon"
                                className="size-13 shrink-0"
                                disabled={!canSend}
                                aria-label="إرسال"
                            >
                                <Send className="size-5" />
                            </Button>
                        </form>
                    </div>
                ) : (
                    <div className="relative flex flex-col items-start gap-0">
                        {showSpotlight ? (
                            <div
                                className="pointer-events-none absolute bottom-[calc(100%+0.75rem)] left-0 z-60 w-[min(32rem,calc(100vw-1.25rem))] rounded-2xl border border-primary/35 bg-card/95 shadow-[0_12px_40px_-8px_hsl(var(--primary)/0.35)] ring-1 ring-primary/20 backdrop-blur-md duration-300 motion-safe:animate-in motion-safe:zoom-in-95 motion-safe:fade-in motion-safe:slide-in-from-bottom-4 motion-reduce:animate-none"
                                role="note"
                            >
                                <div className="flex flex-col gap-4 px-4 py-4 text-right sm:flex-row sm:items-start sm:gap-5 sm:px-5 sm:py-4">
                                    <span className="mx-auto grid size-12 shrink-0 place-items-center rounded-2xl bg-primary/12 text-primary sm:mx-0">
                                        <MessageCircle
                                            className="size-7"
                                            aria-hidden
                                        />
                                    </span>
                                    <div className="min-w-0 flex-1 space-y-2">
                                        <p className="text-base font-bold text-foreground sm:text-lg">
                                            مساعد همة جاهز هنا
                                        </p>
                                        <p className="text-sm leading-relaxed text-muted-foreground sm:text-[0.9375rem]">
                                            اضغط الرمز أدناه للدردشة عن
                                            المبادرات والتطوع في الأردن، أو عن
                                            النقاط والاستبدال.
                                        </p>
                                    </div>
                                </div>
                                <p className="border-t border-border/80 px-4 py-2.5 text-center text-[0.7rem] font-medium text-muted-foreground sm:px-5 sm:text-xs">
                                    اضغط أي مكان على الشاشة للمتابعة دون فتح
                                    المحادثة
                                </p>
                                <span
                                    className="pointer-events-none absolute -bottom-1.5 left-8 size-3 rotate-45 border-r border-b border-primary/25 bg-card/95 sm:left-10"
                                    aria-hidden
                                />
                            </div>
                        ) : null}
                        <div
                            className={`relative inline-flex size-16 items-center justify-center sm:size-18 ${showSpotlight ? 'motion-safe:drop-shadow-[0_0_28px_hsl(var(--primary)/0.65)]' : ''}`}
                        >
                            {showSpotlight ? (
                                <>
                                    <span
                                        className="pointer-events-none absolute -inset-5 animate-pulse rounded-full border-2 border-primary/55 motion-reduce:hidden"
                                        aria-hidden
                                    />
                                    <span
                                        className="pointer-events-none absolute -inset-2 rounded-full bg-primary/20 motion-reduce:hidden"
                                        aria-hidden
                                    />
                                </>
                            ) : null}
                            <span
                                className="pointer-events-none absolute inset-0 animate-ping rounded-full bg-primary/35 motion-reduce:hidden"
                                aria-hidden
                            />
                            <Tooltip
                                open={showSpotlight ? false : undefined}
                                delayDuration={250}
                            >
                                <TooltipTrigger asChild>
                                    <Button
                                        type="button"
                                        size="icon"
                                        className={`relative z-10 size-18 cursor-pointer rounded-full shadow-lg motion-safe:animate-[chatbot-float_2.6s_ease-in-out_infinite] motion-reduce:animate-none ${showSpotlight ? 'scale-105 ring-[3px] ring-primary/80 ring-offset-2 ring-offset-transparent motion-reduce:scale-100 motion-reduce:ring-0' : ''}`}
                                        onClick={() => {
                                            dismissSpotlight();
                                            setOpen(true);
                                        }}
                                        aria-label="فتح مساعد همة"
                                    >
                                        <MessageCircle className="size-8 sm:size-9" />
                                    </Button>
                                </TooltipTrigger>
                                <TooltipContent
                                    side="top"
                                    sideOffset={8}
                                    className="max-w-xs border border-primary/20 px-3 py-2 text-right text-xs text-primary-foreground"
                                    dir="rtl"
                                >
                                    مساعد همة — انقر لفتح المحادثة
                                </TooltipContent>
                            </Tooltip>
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}
