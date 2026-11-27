export default function PrimaryButton({
    className = "",
    disabled,
    children,
    ...props
}) {
    return (
        <button
            {...props}
            className={`parent-button-fit-1 font-bold text-sm ` + className}
            disabled={disabled}
        >
            {children}
        </button>
    );
}
