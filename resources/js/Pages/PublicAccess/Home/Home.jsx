import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Hero from "./Section/Hero";

export default function Home() {
    return (
        <AuthenticatedLayout>
            <Head title="Home" />

            <div className="hero_section-parent-1">
                <Hero />
            </div>
        </AuthenticatedLayout>
    );
}
