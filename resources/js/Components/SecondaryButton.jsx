export default function SecondaryButton({
    type = "button",
    className = "",
    disabled,
    children,
    ...props
}) {
    return (
        <button
            {...props}
            className={`parent-button-fit-2 font-bold text-sm ` + className}
            disabled={disabled}
        >
            {children}
        </button>
    );
}
