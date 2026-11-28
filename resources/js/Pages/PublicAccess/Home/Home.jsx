import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Hero from "./Section/Hero";
import PostsList from "./Section/PostsList";
import SearchResults from "./Section/SearchResults";

export default function Home({ posts }) {
    return (
        <AuthenticatedLayout>
            <Head title="Home" />

            <section className="hero_section-parent-1">
                <Hero />
            </section>

            <div className="section-parent-1 -mt-12">
                <PostsList posts={posts} />
            </div>

            {/* <div className="top-section-parent-1">
                <SearchResults />
            </div> */}
        </AuthenticatedLayout>
    );
}
