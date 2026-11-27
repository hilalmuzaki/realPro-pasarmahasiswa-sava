export default function CTAPrimaryButton({
    className = "",
    disabled,
    children,
    ...props
}) {
    return (
        <button
            {...props}
            className={`parent-cta-1 font-bold text-sm ` + className}
            disabled={disabled}
        >
            {children}
        </button>
    );
}
