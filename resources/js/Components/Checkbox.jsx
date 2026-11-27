export default function Checkbox({ className = "", ...props }) {
    return (
        <input
            {...props}
            type="checkbox"
            className={
                "rounded-sm lg:rounded-md bg-transparent border-black1 dark:border-white1 shadow-sm text-primary focus:ring-primary text-black1 " +
                className
            }
        />
    );
}
