export default function Section5({ category, subCategory, description }) {
    return (
        <div className="flex flex-col gap-3">
            <div className="flex flex-wrap gap-2">
                <span className="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white1">
                    Category: {category}
                </span>
                <span className="rounded-full border border-primary px-3 py-1 text-xs font-semibold text-primary">
                    Sub Category: {subCategory}
                </span>
            </div>
            <div className="flex flex-col gap-1">
                <p className="text-xs font-semibold uppercase tracking-wide text-black1 opacity-50">
                    Description
                </p>
                <p className="text-sm leading-relaxed text-black1">
                    {description}
                </p>
            </div>
        </div>
    );
}
