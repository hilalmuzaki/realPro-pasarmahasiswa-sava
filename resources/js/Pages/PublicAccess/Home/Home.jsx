import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Hero from "./Section/Hero";
import PostsList from "./Section/PostsList";
import Results from "./Section/Results";

export default function Home() {
    return (
        <AuthenticatedLayout>
            <Head title="Home" />

            <section className="hero_section-parent-1">
                <Hero />
            </section>

            <div className="section-parent-1 -mt-12">
                <PostsList />
            </div>

            {/* <div className="top-section-parent-1">
                <Results />
            </div> */}
        </AuthenticatedLayout>
    );
}
