import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import { formatAddress } from "@/Utils/formatters";
import { HeartIcon, ShoppingCartIcon } from "@heroicons/react/24/outline";
import {
    HeartIcon as HeartIconSolid,
    ShoppingCartIcon as ShoppingCartIconSolid,
} from "@heroicons/react/24/solid";
import { router, usePage } from "@inertiajs/react";
import { useState } from "react";

export default function Section3({
    postId,
    sellerName,
    postTitle,
    userAddress,
    isFavourite = false,
    isInCart = false,
    isAuthenticated = false,
}) {
    const whatsappNumber =
        usePage().props.whatsappNumber ||
        import.meta.env.VITE_WHATSAPP_NUMBER ||
        "";
    const [processingAction, setProcessingAction] = useState(null);

    const buildWhatsappMessage = () => {
        const formattedAddress = formatAddress(userAddress);

        return encodeURIComponent(
            `Halo kak ${sellerName}, Saya mau order ${postTitle}. Tolong diantarkan ke ${formattedAddress}.`,
        );
    };

    const handleOrder = () => {
        const message = buildWhatsappMessage();
        window.open(
            `https://wa.me/${whatsappNumber}?text=${message}`,
            "_blank",
            "noopener,noreferrer",
        );
    };

    const handleToggleFavourite = () => {
        if (!isAuthenticated) {
            router.visit(route("login"));
            return;
        }

        router.post(
            route("favourites.toggle", postId),
            {},
            {
                preserveScroll: true,
                onStart: () => setProcessingAction("favourite"),
                onFinish: () => setProcessingAction(null),
            },
        );
    };

    const handleToggleCart = () => {
        if (!isAuthenticated) {
            router.visit(route("login"));
            return;
        }

        router.post(
            route("cart.toggle", postId),
            {},
            {
                preserveScroll: true,
                onStart: () => setProcessingAction("cart"),
                onFinish: () => setProcessingAction(null),
            },
        );
    };

    const favouriteLabel = isFavourite
        ? "Remove from Favourites"
        : "Add to Favourites";
    const cartLabel = isInCart
        ? "Remove from Shopping Cart"
        : "Add to Shopping Cart";

    return (
        <div className="div-row-context-child-1">
            <CTAPrimaryButton
                type="button"
                onClick={handleToggleFavourite}
                disabled={processingAction === "favourite"}
                className="ml-auto items-center justify-center"
                title={favouriteLabel}
                aria-label={favouriteLabel}
            >
                {isFavourite ? (
                    <HeartIconSolid
                        className="size-5 text-red1"
                        title={favouriteLabel}
                    />
                ) : (
                    <HeartIcon className="size-5" title={favouriteLabel} />
                )}
            </CTAPrimaryButton>

            <CTAPrimaryButton
                type="button"
                onClick={handleToggleCart}
                disabled={processingAction === "cart"}
                className="items-center justify-center"
                title={cartLabel}
                aria-label={cartLabel}
            >
                {isInCart ? (
                    <ShoppingCartIconSolid
                        className="size-5 text-primary"
                        title={cartLabel}
                    />
                ) : (
                    <ShoppingCartIcon className="size-5" title={cartLabel} />
                )}
            </CTAPrimaryButton>

            <CTAPrimaryButton type="button" onClick={handleOrder}>
                Order via WhatsApp
            </CTAPrimaryButton>
        </div>
    );
}
