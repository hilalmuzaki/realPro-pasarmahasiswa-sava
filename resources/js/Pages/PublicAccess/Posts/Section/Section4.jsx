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
        <div className="div-context-child-1">
            <h3 className="notes-1">Seller Information:</h3>
            <div className="flex flex-col gap-1">
                <p className="body-1 font-bold text-black1">{seller?.name}</p>
                <p className="info-1">
                    @{seller?.username}
                </p>
                <p className="notes-1">{address}</p>
            </div>
        </div>
    );
}
