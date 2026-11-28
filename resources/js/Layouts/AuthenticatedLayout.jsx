import PrimaryNav from "@/Navigations/Primary";
import Notification from "@/Pages/PublicAccess/Notification";

export default function AuthenticatedLayout({ header, children }) {
    return (
        <div className="min-h-screen bg-white1 text-black1">
            <PrimaryNav />
            <Notification />

            <main>{children}</main>
        </div>
    );
}
