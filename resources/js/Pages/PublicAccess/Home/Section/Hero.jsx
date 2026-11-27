import { ComputerDesktopIcon, DevicePhoneMobileIcon, DeviceTabletIcon, ServerIcon } from "@heroicons/react/24/outline";
import CardCategory from "@/Components/CardCategory";

const categories = [
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "HP" },
    { icon: <DeviceTabletIcon className="size-10" />, label: "Tablet" },
    { icon: <ComputerDesktopIcon className="size-10" />, label: "Desktop" },
    { icon: <ServerIcon className="size-10" />, label: "Accessories" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Pakaian Pria" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Pakaian Wanita" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Peralatan Mandi" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Skincare" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Makeup" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Parfum" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Furnitur" },
    { icon: <DevicePhoneMobileIcon className="size-10" />, label: "Alat Masak" },
];

export default function Hero() {
    const columns = Math.max(1, Math.ceil(categories.length / 2));

    return (
        <section className="hero_section-parent-1">
            <div
                className="hero-group-category-1"
                style={{ "--category-cols": columns }}
            >
                {categories.map((category) => (
                    <CardCategory
                        key={category.label}
                        icon={category.icon}
                        label={category.label}
                    />
                ))}
            </div>
        </section>
    );
}
