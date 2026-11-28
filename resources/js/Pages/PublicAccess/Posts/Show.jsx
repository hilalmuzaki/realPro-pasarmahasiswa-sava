import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Section1 from "./Section/Section1";
import Section2 from "./Section/Section2";
import Section3 from "./Section/Section3";
import Section4 from "./Section/Section4";
import Section5 from "./Section/Section5";

export default function Show({
    post,
    authUser,
    isFavourite = false,
    isInCart = false,
}) {
    const userAddress = authUser?.address
        ? (() => {
              try {
                  return typeof authUser.address === "string"
                      ? JSON.parse(authUser.address)
                      : authUser.address;
              } catch {
                  return { detail: authUser.address };
              }
          })()
        : null;

    const isAuthenticated = Boolean(authUser);

    return (
        <AuthenticatedLayout>
            <Head title={post.title} />

            <div className="top-section-parent-1">
                {/* ── MOBILE: cols-1 ── */}
                <div className="flex flex-col gap-6 sm:hidden">
                    <Section1 thumbnail={post.thumbnail} photos={post.photos} />
                    <Section2 title={post.title} price={post.price} />
                    <Section3
                        postId={post.id}
                        sellerName={post.seller.name}
                        postTitle={post.title}
                        userAddress={userAddress}
                        isFavourite={isFavourite}
                        isInCart={isInCart}
                        isAuthenticated={isAuthenticated}
                    />
                    <Section4 seller={post.seller} />
                    <Section5
                        category={post.category}
                        subCategory={post.sub_category}
                        description={post.description}
                    />
                </div>

                {/* ── TABLET (sm): cols-1, inner grid cols-5 ── */}
                <div className="hidden flex-col gap-6 sm:flex lg:hidden">
                    <Section1 thumbnail={post.thumbnail} photos={post.photos} />

                    {/* cols-5 row: Section2 (3 cols) + Section5 (2 cols) */}
                    <div className="grid grid-cols-5 gap-6">
                        <div className="flex flex-col col-span-3 gap-4">
                            <Section2 title={post.title} price={post.price} />
                            <Section3
                                postId={post.id}
                                sellerName={post.seller.name}
                                postTitle={post.title}
                                userAddress={userAddress}
                                isFavourite={isFavourite}
                                isInCart={isInCart}
                                isAuthenticated={isAuthenticated}
                            />
                            <Section4 seller={post.seller} />
                        </div>
                        <div className="col-span-2">
                            <Section5
                                category={post.category}
                                subCategory={post.sub_category}
                                description={post.description}
                            />
                        </div>
                    </div>
                </div>

                {/* ── DESKTOP (lg): cols-5 ── */}
                <div className="hidden grid-cols-5 gap-6 lg:grid">
                    {/* Row 1: Section1 (3 cols) + Section5 (2 cols) */}
                    <div className="col-span-3">
                        <Section1
                            thumbnail={post.thumbnail}
                            photos={post.photos}
                        />
                    </div>
                    <div className="flex flex-col col-span-2 gap-5">
                        <Section3
                            postId={post.id}
                            sellerName={post.seller.name}
                            postTitle={post.title}
                            userAddress={userAddress}
                            isFavourite={isFavourite}
                            isInCart={isInCart}
                            isAuthenticated={isAuthenticated}
                        />
                        <Section5
                            category={post.category}
                            subCategory={post.sub_category}
                            description={post.description}
                        />
                    </div>

                    {/* Row 2: Section2 (3 cols) */}
                    <div className="col-span-3">
                        <Section2 title={post.title} price={post.price} />
                    </div>

                    {/* Row 4: Section4 (3 cols) */}
                    <div className="col-span-3">
                        <Section4 seller={post.seller} />
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
