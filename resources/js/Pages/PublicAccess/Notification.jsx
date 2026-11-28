import { usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Notification() {
    const notification = usePage().props.flash?.notification;
    const [visible, setVisible] = useState(Boolean(notification));

    useEffect(() => {
        if (!notification) {
            setVisible(false);
            return undefined;
        }

        setVisible(true);
        const timeout = window.setTimeout(() => setVisible(false), 10000);

        return () => window.clearTimeout(timeout);
    }, [notification]);

    if (!visible || !notification) {
        return null;
    }

    return (
        <div
            className="fixed right-4 top-4 z-[999999] max-w-sm rounded-xl bg-red1 px-5 py-4 font-medium text-white1 shadow-lg"
            role="alert"
            aria-live="assertive"
        >
            {notification}
        </div>
    );
}