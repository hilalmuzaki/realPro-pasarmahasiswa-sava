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
    { icon: SmartPhone01Icon, label: "Smartphone" },
    { icon: Tablet01Icon, label: "Tablet" },
    { icon: ComputerIcon, label: "Desktop" },
    { icon: HeadphonesIcon, label: "Accessories" },
    { icon: TShirtIcon, label: "Men's Clothing" },
    { icon: Dress01Icon, label: "Women's Clothing" },
    { icon: Bathtub01Icon, label: "Shower Needs" },
    { icon: DropperIcon, label: "Skincare" },
    { icon: BlushBrush01Icon, label: "Makeup" },
    { icon: PerfumeIcon, label: "Parfume" },
    { icon: Sofa01Icon, label: "Furniture" },
    { icon: CookingPotIcon, label: "Cooking Needs" },
];

export default function Hero() {
    const columns = Math.max(1, Math.ceil(categories.length / 2));

    return (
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
    );
}
