import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Hero from "./Section/Hero";
import PostsList from "./Section/PostsList";

export default function Home() {
    return (
        <AuthenticatedLayout>
            <Head title="Home" />

            <Hero />

            <div className="section-parent-1 -mt-14">
                <PostsList className="" />
            </div>
        </AuthenticatedLayout>
    );
}
