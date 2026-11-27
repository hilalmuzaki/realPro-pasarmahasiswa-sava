export default function CardCategory({
    icon,
    label,
    className = "",
    ...props
}) {
    return (
        <div
            {...props}
            className={`div-context-child-1 ` + className}
        >
            <div className="flex p-4 justify-center items-center rounded-full border border-white1 text-white1 hover:border-none hover:bg-secondary hover:text-black1 cursor-pointer">
                {icon}
            </div>
            <p className="text-center notes-1">{label}</p>
        </div>
    );
}
