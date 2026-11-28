export default function Section2({ title, price }) {
    // Format: RP123.456 (dots as thousand separators, no decimals)
    const formattedPrice =
        "RP" +
        Number(price).toLocaleString("id-ID", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        });

    return (
        <div className="flex flex-col gap-1">
            <h1 className="text-xl font-bold text-black1 lg:text-2xl">
                {title}
            </h1>
            <p className="text-lg font-bold text-primary lg:text-xl">
                {formattedPrice}
            </p>
        </div>
    );
}
