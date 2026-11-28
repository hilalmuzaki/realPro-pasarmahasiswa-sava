import { Link } from "@inertiajs/react";

export default function PostCard({ id, slug, thumbnail, title, price, seller }) {
    // Format: RP123.456 (dots as thousand separators, no decimals)
    const formattedPrice =
        "RP" +
        Number(price).toLocaleString("id-ID", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        });

    const sellerAddress = seller?.address
        ? (() => {
              try {
                  const parsed =
                      typeof seller.address === "string"
                          ? JSON.parse(seller.address)
                          : seller.address;
                  return [parsed.district, parsed.city].filter(Boolean).join(", ");
              } catch {
                  return seller.address;
              }
          })()
        : "";

    return (
        <Link href={`/posts/${slug}`} className="block">
            <div className="card_post-parent-1 overflow-hidden rounded-2xl bg-white1 shadow-sm transition-shadow hover:shadow-md lg:rounded-3xl">
                <img
                    src={thumbnail}
                    className="aspect-[4/5] w-full rounded-t-2xl object-cover object-center lg:rounded-t-3xl"
                    alt={title}
                    title={title}
                />
                <div className="card_post-text_area-1 p-3">
                    <div className="div-context-no_gap-1 flex flex-col gap-1">
                        <h3 className="body-1 line-clamp-2 font-semibold text-black1">
                            {title}
                        </h3>
                        <p className="body-1 font-bold text-primary">
                            {formattedPrice}
                        </p>
                        {sellerAddress && (
                            <p className="line-clamp-1 text-xs text-black1 opacity-50">
                                {sellerAddress}
                            </p>
                        )}
                    </div>
                </div>
            </div>
        </Link>
    );
}
