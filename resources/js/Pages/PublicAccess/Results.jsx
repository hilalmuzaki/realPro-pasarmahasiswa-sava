import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import PostCard from "@/Components/PostCard";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { useEffect, useState } from "react";

const fieldClassName =
    "w-full rounded-xl border border-black1/20 bg-white1 px-3 py-2 text-sm text-black1 focus:border-primary focus:ring-primary";

export default function Results({ posts, filters, categories }) {
    const [form, setForm] = useState({
        ...filters,
        category: filters.category ?? "",
        sub_category: filters.sub_category ?? "",
        sort: filters.sort ?? "price_asc",
        min_price: filters.min_price ?? "",
        max_price: filters.max_price ?? "",
    });

    useEffect(() => {
        setForm({
            ...filters,
            category: filters.category ?? "",
            sub_category: filters.sub_category ?? "",
            sort: filters.sort ?? "price_asc",
            min_price: filters.min_price ?? "",
            max_price: filters.max_price ?? "",
        });
    }, [filters]);

    const updateField = (field, value) => {
        setForm((current) => ({ ...current, [field]: value }));
    };

    const submitFilters = (event) => {
        event.preventDefault();
        router.get(route("search"), form, { preserveScroll: true });
    };

    return (
        <AuthenticatedLayout>
            <Head title="Search Results" />

            <div className="top-section-parent-1">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <form
                        onSubmit={submitFilters}
                        className="mb-8 grid grid-cols-1 gap-4 rounded-2xl border border-black1/10 bg-white1 p-4 sm:grid-cols-2 lg:grid-cols-6"
                    >
                        <div>
                            <label
                                htmlFor="category"
                                className="mb-1 block text-sm font-medium text-black1"
                            >
                                Category
                            </label>
                            <select
                                id="category"
                                className={fieldClassName}
                                value={form.category}
                                onChange={(event) => {
                                    updateField("category", event.target.value);
                                    updateField("sub_category", "");
                                }}
                            >
                                <option value="">All categories</option>
                                {Object.keys(categories).map((category) => (
                                    <option key={category} value={category}>
                                        {category}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div>
                            <label
                                htmlFor="sub_category"
                                className="mb-1 block text-sm font-medium text-black1"
                            >
                                Sub Category
                            </label>
                            <select
                                id="sub_category"
                                className={fieldClassName}
                                value={form.sub_category}
                                onChange={(event) =>
                                    updateField("sub_category", event.target.value)
                                }
                                disabled={!form.category}
                            >
                                <option value="">All sub-categories</option>
                                {(categories[form.category] ?? []).map(
                                    (subCategory) => (
                                        <option
                                            key={subCategory}
                                            value={subCategory}
                                        >
                                            {subCategory}
                                        </option>
                                    ),
                                )}
                            </select>
                        </div>

                        <div>
                            <label
                                htmlFor="sort"
                                className="mb-1 block text-sm font-medium text-black1"
                            >
                                Other
                            </label>
                            <select
                                id="sort"
                                className={fieldClassName}
                                value={form.sort}
                                onChange={(event) =>
                                    updateField("sort", event.target.value)
                                }
                            >
                                <option value="recent">Recent</option>
                                <option value="price_desc">
                                    Price - High to Low
                                </option>
                                <option value="price_asc">
                                    Price - Low to High
                                </option>
                                <option value="price_range">Range of Price</option>
                            </select>
                        </div>

                        {form.sort === "price_range" && (
                            <>
                                <div>
                                    <label
                                        htmlFor="min_price"
                                        className="mb-1 block text-sm font-medium text-black1"
                                    >
                                        Minimum Price
                                    </label>
                                    <input
                                        id="min_price"
                                        type="number"
                                        min="0"
                                        className={fieldClassName}
                                        value={form.min_price}
                                        onChange={(event) =>
                                            updateField(
                                                "min_price",
                                                event.target.value,
                                            )
                                        }
                                    />
                                </div>
                                <div>
                                    <label
                                        htmlFor="max_price"
                                        className="mb-1 block text-sm font-medium text-black1"
                                    >
                                        Maximum Price
                                    </label>
                                    <input
                                        id="max_price"
                                        type="number"
                                        min="0"
                                        className={fieldClassName}
                                        value={form.max_price}
                                        onChange={(event) =>
                                            updateField(
                                                "max_price",
                                                event.target.value,
                                            )
                                        }
                                    />
                                </div>
                            </>
                        )}

                        <div className="flex items-end">
                            <CTAPrimaryButton type="submit" className="w-full">
                                Apply Filters
                            </CTAPrimaryButton>
                        </div>
                    </form>

                    <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                        {posts.map((post) => (
                            <PostCard
                                key={post.id}
                                id={post.id}
                                slug={post.slug}
                                thumbnail={post.thumbnail}
                                title={post.title}
                                price={post.price}
                                seller={post.seller}
                            />
                        ))}
                    </div>

                    {posts.length === 0 && (
                        <p className="py-12 text-center text-black1">
                            No posts match your filters.
                        </p>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
