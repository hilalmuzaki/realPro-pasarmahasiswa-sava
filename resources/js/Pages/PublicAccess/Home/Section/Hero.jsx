import { DevicePhoneMobileIcon } from "@heroicons/react/24/outline";
import CardCategory from "@/Components/CardCategory";

export default function Hero() {
    return (
        <section className="hero_section-parent-1">
            <div className="hero-group-category-1">
                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="HP"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Tablet"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Desktop"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Accessories"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Pakaian Pria"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Pakaian Wanita"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Peralatan Mandi"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Skincare"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Makeup"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Parfum"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Furnitur"
                />

                <CardCategory
                    icon={<DevicePhoneMobileIcon className="size-10" />}
                    label="Alat Masak"
                />
            </div>
        </section>
    );
}
