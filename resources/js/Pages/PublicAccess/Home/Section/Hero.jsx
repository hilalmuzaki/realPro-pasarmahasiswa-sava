import { BeakerIcon, DevicePhoneMobileIcon } from "@heroicons/react/24/outline";

export default function Hero() {
    return (
        <section className="hero_section-parent-1">
            <div className="hero-group-category-1">
                <div className="div-context-child-1">
                    <div className="flex p-4 justify-center items-center rounded-full border border-white1">
                        <DevicePhoneMobileIcon className="size-10" />
                    </div>
                    <p className="text-center notes-1">HP & Tablet</p>
                </div>
            </div>
        </section>
    );
}
