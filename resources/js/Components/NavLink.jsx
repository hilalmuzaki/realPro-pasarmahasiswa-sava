import { Link } from '@inertiajs/react';

export default function NavLink({
    active = false,
    className = '',
    children,
    ...props
}) {
    return (
        <Link
            {...props}
            className={
                'nav-link-1 ' +
                (active
                    ? 'bg-black1/5 text-black1'
                    : ' ') +
                className
            }
        >
            {children}
        </Link>
    );
}
