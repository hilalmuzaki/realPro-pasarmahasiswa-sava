import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import DangerButton from "@/Components/DangerButton";
import PostCard from "@/Components/PostCard";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { HeartIcon } from "@heroicons/react/24/outline";
import { Head, Link, router } from "@inertiajs/react";
import { useState } from "react";

export default function Favourites({ posts = [] }) {
    const [busyPostId, setBusyPostId] = useState(null);

    const handleRemoveFavourite = (postId) => {
        router.delete(route("favourites.destroy", postId), {
            preserveScroll: true,
            onStart: () => setBusyPostId(postId),
            onFinish: () => setBusyPostId(null),
        });
    };

    const handleAddToCart = (postId) => {
        router.post(
            route("cart.store", postId),
            { quantity: 1 },
            {
                preserveScroll: true,
                onStart: () => setBusyPostId(postId),
                onFinish: () => setBusyPostId(null),
            },
        );
    };

    return (
        <AuthenticatedLayout>
            <Head title="Favourites" />

            <div className="top-section-parent-1">
                <section className="section-child-1">
                    <div className="flex flex-wrap items-center justify-between gap-4 border-b border-black1/10 pb-4">
                        <div className="flex items-center gap-3">
                            <HeartIcon className="size-7 text-primary" />
                            <div>
                                <h1 className="title-1 font-bold text-black1">
                                    Favourites
                                </h1>
                                <p className="notes-1 text-black1/60">
                                    {posts.length}{" "}
                                    {posts.length === 1 ? "item" : "items"} saved
                                </p>
                            </div>
                        </div>

                        <Link href={route("home")}>
                            <CTAPrimaryButton type="button">
                                Browse Products
                            </CTAPrimaryButton>
                        </Link>
                    </div>

                    {posts.length === 0 ? (
                        <div className="flex flex-col items-center justify-center gap-4 rounded-2xl border border-black1/10 bg-white1 px-6 py-16 text-center">
                            <HeartIcon className="size-12 text-black1/40" />
                            <div className="flex flex-col gap-1">
                                <h2 className="body-1 font-bold text-black1">
                                    No favourite items yet
                                </h2>
                                <p className="notes-1 text-black1/60">
                                    Save items you love so you can easily find and order them later.
                                </p>
                            </div>
                            <Link href={route("home")}>
                                <CTAPrimaryButton type="button">
                                    Explore Marketplace
                                </CTAPrimaryButton>
                            </Link>
                        </div>
                    ) : (
                        <div className="div-grid-cols-235-1">
                            {posts.map((post) => (
                                <div
                                    key={post.id}
                                    className="flex flex-col gap-3 rounded-2xl border border-black1/10 bg-white1 p-3 lg:rounded-3xl"
                                >
                                    <PostCard
                                        id={post.id}
                                        slug={post.slug}
                                        thumbnail={post.thumbnail}
                                        title={post.title}
                                        price={post.price}
                                        seller={post.seller}
                                    />

                                    <div className="flex flex-col gap-2">
                                        <CTAPrimaryButton
                                            type="button"
                                            disabled={busyPostId === post.id}
                                            onClick={() =>
                                                handleAddToCart(post.id)
                                            }
                                            className="!w-full items-center justify-center"
                                        >
                                            {post.in_cart
                                                ? "Add More to Cart"
                                                : "Add to Cart"}
                                        </CTAPrimaryButton>

                                        <DangerButton
                                            type="button"
                                            disabled={busyPostId === post.id}
                                            onClick={() =>
                                                handleRemoveFavourite(post.id)
                                            }
                                            className="w-full justify-center"
                                        >
                                            Remove
                                        </DangerButton>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </section>
            </div>
        </AuthenticatedLayout>
    );
}
