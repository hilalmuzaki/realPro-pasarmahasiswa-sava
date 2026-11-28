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
    { icon: SmartPhone01Icon, label: "Smartphone", category: "Electronics" },
    { icon: Tablet01Icon, label: "Tablet", category: "Electronics" },
    { icon: ComputerIcon, label: "Desktop", category: "Electronics" },
    { icon: HeadphonesIcon, label: "Accessories", category: "Electronics" },
    { icon: TShirtIcon, label: "Men's Clothing", category: "Fashion" },
    { icon: Dress01Icon, label: "Women's Clothing", category: "Fashion" },
    { icon: Bathtub01Icon, label: "Shower Needs", category: "Personal Care" },
    { icon: DropperIcon, label: "Skincare", category: "Personal Care" },
    { icon: BlushBrush01Icon, label: "Makeup", category: "Personal Care" },
    { icon: PerfumeIcon, label: "Parfume", category: "Personal Care" },
    { icon: Sofa01Icon, label: "Furniture", category: "Living" },
    { icon: CookingPotIcon, label: "Cooking Needs", category: "Living" },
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
                    href={route("search", {
                        category: category.category,
                        sub_category: category.label,
                    })}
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
