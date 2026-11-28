export default function Section4({ seller }) {
    const address = seller?.address
        ? (() => {
              try {
                  const parsed =
                      typeof seller.address === "string"
                          ? JSON.parse(seller.address)
                          : seller.address;
                  return [
                      parsed.village,
                      parsed.district,
                      parsed.city,
                      parsed.province,
                  ]
                      .filter(Boolean)
                      .join(", ");
              } catch {
                  return seller.address;
              }
          })()
        : "Address not provided";

    return (
        <div className="flex flex-col gap-2 rounded-2xl bg-white1 p-4 shadow-sm">
            <h3 className="font-bold text-black1">Seller Information</h3>
            <div className="flex flex-col gap-1">
                <p className="font-semibold text-black1">{seller?.name}</p>
                <p className="text-sm text-black1 opacity-60">
                    @{seller?.username}
                </p>
                <p className="text-sm text-black1 opacity-70">{address}</p>
            </div>
        </div>
    );
}
