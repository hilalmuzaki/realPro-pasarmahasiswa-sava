import { HugeiconsIcon } from "@hugeicons/react";
import {
    Bathtub01Icon,
    BlushBrush01Icon,
    ComputerIcon,
    CookingPotIcon,
    Dress01Icon,
    DropperIcon,
    HeadphonesIcon,
    PerfumeIcon,
    SmartPhone01Icon,
    Sofa01Icon,
    TShirtIcon,
    Tablet01Icon,
} from "@hugeicons/core-free-icons";
import CardCategory from "@/Components/CardCategory";

const categories = [
    { icon: SmartPhone01Icon, label: "HP" },
    { icon: Tablet01Icon, label: "Tablet" },
    { icon: ComputerIcon, label: "Desktop" },
    { icon: HeadphonesIcon, label: "Accessories" },
    { icon: TShirtIcon, label: "Pakaian Pria" },
    { icon: Dress01Icon, label: "Pakaian Wanita" },
    { icon: Bathtub01Icon, label: "Peralatan Mandi" },
    { icon: DropperIcon, label: "Skincare" },
    { icon: BlushBrush01Icon, label: "Makeup" },
    { icon: PerfumeIcon, label: "Parfum" },
    { icon: Sofa01Icon, label: "Furnitur" },
    { icon: CookingPotIcon, label: "Alat Masak" },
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
                        icon={
                            <HugeiconsIcon
                                icon={category.icon}
                                size={40}
                                strokeWidth={1.5}
                                className="size-10"
                            />
                        }
                        label={category.label}
                    />
                ))}
            </div>
        </section>
    );
}
