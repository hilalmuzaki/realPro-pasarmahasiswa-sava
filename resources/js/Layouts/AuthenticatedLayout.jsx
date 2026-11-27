import PrimaryNav from "@/Navigations/Primary";
import { Link, usePage } from "@inertiajs/react";
import { useState } from "react";

export default function AuthenticatedLayout({ header, children }) {
    return (
        <div className="min-h-screen bg-white1 text-black1">
            <PrimaryNav />

            <main className="top-section-parent-1">{children}</main>
        </div>
    );
}
