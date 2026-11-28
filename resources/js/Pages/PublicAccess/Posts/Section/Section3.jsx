import CTAPrimaryButton from "@/Components/CTAPrimaryButton";

export default function Section3({ sellerName, postTitle, userAddress }) {
    const waNumber = "6289612812239";

    const buildWaMessage = () => {
        const address = userAddress
            ? [
                  userAddress.detail,
                  userAddress.village,
                  userAddress.district,
                  userAddress.city,
                  userAddress.province,
              ]
                  .filter(Boolean)
                  .join(", ")
            : "(address not set)";

        return encodeURIComponent(
            `Halo kak ${sellerName}, Saya ingin order ${postTitle}. tolong diantarkan ke ${address}.`
        );
    };

    const handleOrder = () => {
        const message = buildWaMessage();
        window.open(`https://wa.me/${waNumber}?text=${message}`, "_blank");
    };

    return (
        <div>
            <CTAPrimaryButton onClick={handleOrder}>
                Order via WhatsApp
            </CTAPrimaryButton>
        </div>
    );
}
