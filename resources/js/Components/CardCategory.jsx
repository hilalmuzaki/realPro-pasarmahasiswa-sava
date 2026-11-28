import { Link } from "@inertiajs/react";

export default function CardCategory({
    icon,
    label,
    href,
    className = "",
    ...props
}) {
    const Component = href ? Link : "div";

    return (
        <Component
            {...props}
            {...(href ? { href } : {})}
            className={`div-context-child-1 ${href ? "cursor-pointer " : ""}` + className}
        >
            <div className="flex p-4 justify-center items-center rounded-full border border-white1 text-white1 hover:border-none hover:bg-secondary hover:text-black1 cursor-pointer">
                {icon}
            </div>
            <p className="text-center notes-1">{label}</p>
        </Component>
    );
}
