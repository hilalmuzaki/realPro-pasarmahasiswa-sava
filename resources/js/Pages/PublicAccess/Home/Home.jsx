import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import Hero from "./Section/Hero";

export default function Home() {
    return (
        <AuthenticatedLayout>
            <Head title="Home" />

            <Hero />
        </AuthenticatedLayout>
    );
}