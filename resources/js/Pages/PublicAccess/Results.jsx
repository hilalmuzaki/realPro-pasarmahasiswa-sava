import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";

export default function Results({ posts }) {
    return (
        <AuthenticatedLayout>
            <Head title={"Search" + $search} />

            <div className="top-section-parent-1">
                <div className="div-context-parent-1">
                    <div className="div-row-context-child-1">
                        {/* tempat atribut filter */}
                    </div>
                    <div className="div-grid-cols-235-1">
                        <PostCard
                            key={post.id}
                            id={post.id}
                            slug={post.slug}
                            thumbnail={post.thumbnail}
                            title={post.title}
                            price={post.price}
                            seller={post.seller}
                        />
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
