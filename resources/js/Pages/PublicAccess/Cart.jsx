import Checkbox from "@/Components/Checkbox";
import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import DangerButton from "@/Components/DangerButton";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { formatAddress, formatPrice } from "@/Utils/formatters";
import {
    MinusIcon,
    PlusIcon,
    ShoppingCartIcon,
} from "@heroicons/react/24/outline";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";

export default function Cart({ cartItems = [], userAddress = null }) {
    const whatsappNumber =
        usePage().props.whatsappNumber ||
        import.meta.env.VITE_WHATSAPP_NUMBER ||
        "";
    const [selectedIds, setSelectedIds] = useState(() =>
        cartItems.map((item) => item.id),
    );
    const [busyPostId, setBusyPostId] = useState(null);
    const [isCheckingOut, setIsCheckingOut] = useState(false);

    useEffect(() => {
        const availableIds = new Set(cartItems.map((item) => item.id));
        setSelectedIds((current) => {
            const filtered = current.filter((id) => availableIds.has(id));
            return filtered.length > 0 || current.length === 0
                ? filtered
                : [];
        });
    }, [cartItems]);

    const allSelected =
        cartItems.length > 0 && selectedIds.length === cartItems.length;

    const toggleSelectAll = () => {
        if (allSelected) {
            setSelectedIds([]);
            return;
        }

        setSelectedIds(cartItems.map((item) => item.id));
    };

    const toggleSelectItem = (postId) => {
        setSelectedIds((current) =>
            current.includes(postId)
                ? current.filter((id) => id !== postId)
                : [...current, postId],
        );
    };

    const handleUpdateQuantity = (postId, nextQuantity) => {
        if (nextQuantity < 1) {
            return;
        }

        router.patch(
            route("cart.update", postId),
            { quantity: nextQuantity },
            {
                preserveScroll: true,
                onStart: () => setBusyPostId(postId),
                onFinish: () => setBusyPostId(null),
            },
        );
    };

    const handleRemoveItem = (postId) => {
        router.delete(route("cart.destroy", postId), {
            preserveScroll: true,
            onStart: () => setBusyPostId(postId),
            onFinish: () => setBusyPostId(null),
        });
    };

    const selectedItems = cartItems.filter((item) =>
        selectedIds.includes(item.id),
    );
    const selectedQuantity = selectedItems.reduce(
        (sum, item) => sum + item.quantity,
        0,
    );
    const totalPrice = selectedItems.reduce(
        (sum, item) => sum + item.subtotal,
        0,
    );

    const buildWhatsappOrderUrl = () => {
        const formattedAddress = formatAddress(userAddress);
        const itemLines = selectedItems
            .map(
                (item, index) =>
                    `${index + 1}. ${item.title} x${item.quantity} (${formatPrice(item.subtotal)}) - Seller: ${item.seller.name}`,
            )
            .join("\n");

        const message = [
            "Hello, I would like to order the following items:",
            itemLines,
            `Total: ${formatPrice(totalPrice)}`,
            `Delivery Address: ${formattedAddress}`,
        ].join("\n\n");

        return `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
    };

    const handleCheckout = () => {
        if (selectedItems.length === 0 || isCheckingOut) {
            return;
        }

        const whatsappUrl = buildWhatsappOrderUrl();
        window.open(whatsappUrl, "_blank", "noopener,noreferrer");

        router.post(
            route("cart.checkout"),
            { post_ids: selectedItems.map((item) => item.id) },
            {
                preserveScroll: true,
                onStart: () => setIsCheckingOut(true),
                onFinish: () => setIsCheckingOut(false),
            },
        );
    };

    return (
        <AuthenticatedLayout>
            <Head title="Shopping Cart" />

            <div className="top-section-parent-1">
                <section className="section-child-1">
                    <div className="flex flex-wrap items-center justify-between gap-4 border-b border-black1/10 pb-4">
                        <div className="flex items-center gap-3">
                            <ShoppingCartIcon className="size-7 text-primary" />
                            <div>
                                <h1 className="title-1 font-bold text-black1">
                                    Shopping Cart
                                </h1>
                                <p className="notes-1 text-black1/60">
                                    {cartItems.length}{" "}
                                    {cartItems.length === 1 ? "product" : "products"} in your cart
                                </p>
                            </div>
                        </div>

                        <Link href={route("home")}>
                            <CTAPrimaryButton type="button">
                                Continue Shopping
                            </CTAPrimaryButton>
                        </Link>
                    </div>

                    {cartItems.length === 0 ? (
                        <div className="flex flex-col items-center justify-center gap-4 rounded-2xl border border-black1/10 bg-white1 px-6 py-16 text-center">
                            <ShoppingCartIcon className="size-12 text-black1/40" />
                            <div className="flex flex-col gap-1">
                                <h2 className="body-1 font-bold text-black1">
                                    Your shopping cart is empty
                                </h2>
                                <p className="notes-1 text-black1/60">
                                    Add products you want to buy and order them together via WhatsApp.
                                </p>
                            </div>
                            <Link href={route("home")}>
                                <CTAPrimaryButton type="button">
                                    Browse Products
                                </CTAPrimaryButton>
                            </Link>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                            <div className="flex flex-col gap-4 lg:col-span-2">
                                <div className="flex items-center justify-between rounded-2xl border border-black1/10 bg-white1 px-4 py-3">
                                    <label className="flex cursor-pointer items-center gap-3 text-sm font-semibold text-black1">
                                        <Checkbox
                                            checked={allSelected}
                                            onChange={toggleSelectAll}
                                            aria-label="Select all cart items"
                                        />
                                        <span>
                                            Select All ({selectedItems.length}/
                                            {cartItems.length})
                                        </span>
                                    </label>
                                </div>

                                {cartItems.map((item) => {
                                    const isSelected = selectedIds.includes(
                                        item.id,
                                    );
                                    const isBusy = busyPostId === item.id;

                                    return (
                                        <div
                                            key={item.id}
                                            className="flex flex-col gap-4 rounded-2xl border border-black1/10 bg-white1 p-4 sm:flex-row sm:items-center sm:justify-between"
                                        >
                                            <div className="flex items-start gap-4">
                                                <Checkbox
                                                    checked={isSelected}
                                                    onChange={() =>
                                                        toggleSelectItem(item.id)
                                                    }
                                                    className="mt-1"
                                                    aria-label={`Select ${item.title}`}
                                                />

                                                <Link
                                                    href={route(
                                                        "posts.show",
                                                        item.slug,
                                                    )}
                                                    className="shrink-0"
                                                >
                                                    <img
                                                        src={item.thumbnail}
                                                        alt={item.title}
                                                        className="h-24 w-20 rounded-xl object-cover"
                                                    />
                                                </Link>

                                                <div className="flex flex-col gap-1">
                                                    <Link
                                                        href={route(
                                                            "posts.show",
                                                            item.slug,
                                                        )}
                                                        className="body-1 font-bold text-black1 hover:text-primary"
                                                    >
                                                        {item.title}
                                                    </Link>
                                                    <p className="notes-1 text-black1/60">
                                                        Seller: {item.seller.name}
                                                    </p>
                                                    <p className="text-sm font-semibold text-primary">
                                                        {formatPrice(item.price)}{" "}
                                                        <span className="font-normal text-black1/60">
                                                            each
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>

                                            <div className="flex flex-wrap items-center justify-between gap-4 sm:flex-col sm:items-end">
                                                <div className="flex items-center gap-2">
                                                    <CTAPrimaryButton
                                                        type="button"
                                                        disabled={
                                                            isBusy ||
                                                            item.quantity <= 1
                                                        }
                                                        onClick={() =>
                                                            handleUpdateQuantity(
                                                                item.id,
                                                                item.quantity - 1,
                                                            )
                                                        }
                                                        className="items-center justify-center px-2.5 py-1.5"
                                                        title="Decrease quantity"
                                                        aria-label={`Decrease quantity of ${item.title}`}
                                                    >
                                                        <MinusIcon
                                                            className="size-4"
                                                            title="Decrease quantity"
                                                        />
                                                    </CTAPrimaryButton>

                                                    <span className="min-w-8 text-center text-sm font-bold text-black1">
                                                        {item.quantity}
                                                    </span>

                                                    <CTAPrimaryButton
                                                        type="button"
                                                        disabled={isBusy}
                                                        onClick={() =>
                                                            handleUpdateQuantity(
                                                                item.id,
                                                                item.quantity + 1,
                                                            )
                                                        }
                                                        className="items-center justify-center px-2.5 py-1.5"
                                                        title="Increase quantity"
                                                        aria-label={`Increase quantity of ${item.title}`}
                                                    >
                                                        <PlusIcon
                                                            className="size-4"
                                                            title="Increase quantity"
                                                        />
                                                    </CTAPrimaryButton>
                                                </div>

                                                <div className="flex items-center gap-3">
                                                    <p className="text-base font-bold text-black1">
                                                        {formatPrice(
                                                            item.subtotal,
                                                        )}
                                                    </p>

                                                    <DangerButton
                                                        type="button"
                                                        disabled={isBusy}
                                                        onClick={() =>
                                                            handleRemoveItem(
                                                                item.id,
                                                            )
                                                        }
                                                    >
                                                        Remove
                                                    </DangerButton>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>

                            <div className="card-parent-2 h-fit">
                                <h2 className="body-1 font-bold text-black1">
                                    Order Summary
                                </h2>

                                <div className="flex flex-col gap-2 border-y border-black1/10 py-4 text-sm">
                                    <div className="flex items-center justify-between">
                                        <span className="text-black1/60">
                                            Selected Products
                                        </span>
                                        <span className="font-semibold text-black1">
                                            {selectedItems.length}
                                        </span>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className="text-black1/60">
                                            Total Quantity
                                        </span>
                                        <span className="font-semibold text-black1">
                                            {selectedQuantity}
                                        </span>
                                    </div>
                                    <div className="flex items-center justify-between pt-2 text-base font-bold">
                                        <span className="text-black1">
                                            Total Price
                                        </span>
                                        <span className="text-primary">
                                            {formatPrice(totalPrice)}
                                        </span>
                                    </div>
                                </div>

                                <div className="flex flex-col gap-1">
                                    <p className="notes-1 font-semibold text-black1">
                                        Delivery Address
                                    </p>
                                    <p className="notes-1 text-black1/60">
                                        {formatAddress(userAddress)}
                                    </p>
                                </div>

                                <CTAPrimaryButton
                                    type="button"
                                    disabled={
                                        selectedItems.length === 0 ||
                                        isCheckingOut
                                    }
                                    onClick={handleCheckout}
                                    className="!w-full items-center justify-center disabled:opacity-50"
                                >
                                    Order via WhatsApp
                                </CTAPrimaryButton>
                            </div>
                        </div>
                    )}
                </section>
            </div>
        </AuthenticatedLayout>
    );
}
