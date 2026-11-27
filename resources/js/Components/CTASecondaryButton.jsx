export default function CTASecondaryButton({
    type = "button",
    className = "",
    disabled,
    children,
    ...props
}) {
    return (
        <button
            {...props}
            className={`parent-cta-2 font-bold text-sm ` + className}
            disabled={disabled}
        >
            {children}
        </button>
    );
}
