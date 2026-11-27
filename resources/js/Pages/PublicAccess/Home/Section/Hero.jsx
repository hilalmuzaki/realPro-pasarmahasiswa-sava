import { DevicePhoneMobileIcon } from "@heroicons/react/24/outline";
import CardCategory from "@/Components/CardCategory";

export default function Hero() {
    return (
        <section className="hero_section-parent-1">
            <div className="hero-group-category-1">
                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-6 text-blue-500" />}
                    label="HP & Tablet"
                />
            </div>
        </section>
    );
}
