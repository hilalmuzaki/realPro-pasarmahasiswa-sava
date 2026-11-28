import ApplicationLogo from "@/Components/ApplicationLogo";
import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import CTASecondaryButton from "@/Components/CTASecondaryButton";
import Dropdown from "@/Components/Dropdown";
import NavLink from "@/Components/NavLink";
import PrimaryButton from "@/Components/PrimaryButton";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink";
import SecondaryButton from "@/Components/SecondaryButton";
import TextInput from "@/Components/TextInput";
import { Link, usePage } from "@inertiajs/react";
import { useState } from "react";
import {
    HeartIcon,
    ShoppingCartIcon,
    BellAlertIcon,
} from "@heroicons/react/24/outline";

export default function Primary() {
    const user = usePage().props.auth.user;

    const [showingNavigationDropdown, setShowingNavigationDropdown] =
        useState(false);

    return (
        <nav className="border-b border-gray-200 bg-white1 fixed w-full z-[999990]">
            <div className="border px-4 sm:px-28 lg:px-36">
                <div className="flex justify-between">
                    <div className="flex">
                        <div className="flex shrink-0 items-center">
                            <Link href={route("home")}>
                                <ApplicationLogo className="block h-7 w-auto fill-current text-gray-800" />
                            </Link>
                        </div>

                        <div className="hidden items-center sm:-my-px sm:ms-10 lg:flex">
                            <NavLink
                                href={route("dashboard")}
                                active={route().current("dashboard")}
                            >
                                Electronics
                            </NavLink>

                            <NavLink
                                href={route("dashboard")}
                                active={route().current("dashboard")}
                            >
                                Fashion
                            </NavLink>

                            <NavLink
                                href={route("dashboard")}
                                active={route().current("dashboard")}
                            >
                                Personal Care
                            </NavLink>

                            <NavLink
                                href={route("dashboard")}
                                active={route().current("dashboard")}
                            >
                                Living
                            </NavLink>
                        </div>
                    </div>

                    <div className="hidden lg:ms-6 lg:flex lg:items-center">
                        <div className="flex items-center gap-3 relative ms-3">
                            <div className="flex gap-1 items-center">
                                <Link
                                    href={route("favourites")}
                                    className="nav-button-icon-parent"
                                >
                                    <HeartIcon className="nav-button-icon-child" />
                                </Link>

                                <Link
                                    href={route("cart")}
                                    className="nav-button-icon-parent"
                                >
                                    <ShoppingCartIcon className="nav-button-icon-child" />
                                </Link>
                            </div>

                            <Dropdown>
                                <Dropdown.Trigger>
                                    <span className="inline-flex rounded-md">
                                        <button
                                            type="button"
                                            className="nav-link-2"
                                        >
                                            {user.name}

                                            <svg
                                                className="-me-0.5 ms-2 h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fillRule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clipRule="evenodd"
                                                />
                                            </svg>
                                        </button>
                                    </span>
                                </Dropdown.Trigger>

                                <Dropdown.Content>
                                    <Dropdown.Link href={route("profile.edit")}>
                                        Profile
                                    </Dropdown.Link>
                                    <Dropdown.Link
                                        href={route("logout")}
                                        method="post"
                                        as="button"
                                    >
                                        Log Out
                                    </Dropdown.Link>
                                </Dropdown.Content>
                            </Dropdown>

                            <Link
                                href="/admin"
                                className="parent-cta-2 font-bold text-sm"
                            >
                                Sell Products
                            </Link>
                        </div>
                    </div>

                    <div className="-me-2 flex items-center lg:hidden">
                        <button
                            onClick={() =>
                                setShowingNavigationDropdown(
                                    (previousState) => !previousState,
                                )
                            }
                            className="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                        >
                            <svg
                                className="h-6 w-6"
                                stroke="currentColor"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    className={
                                        !showingNavigationDropdown
                                            ? "inline-flex"
                                            : "hidden"
                                    }
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    className={
                                        showingNavigationDropdown
                                            ? "inline-flex"
                                            : "hidden"
                                    }
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                <div className="flex justify-between items-center gap-2 mb-3">
                    <div className="grid w-full sm:grid-cols-3 gap-2 items-center">
                        <div className="sm:col-span-2">
                            <TextInput
                                className="w-full border-black1/30"
                                placeholder="Search for items here"
                            />
                        </div>

                        <div className="hidden sm:flex">
                            <TextInput
                                className="w-full border-black1/30"
                                placeholder="Region"
                            />
                        </div>
                    </div>
                    <div className="flex items-center">
                        <div className="hidden lg:flex">
                            <CTAPrimaryButton className="">
                                Search
                            </CTAPrimaryButton>
                        </div>
                    </div>
                </div>
            </div>

            <div
                className={
                    (showingNavigationDropdown ? "block" : "hidden") +
                    " lg:hidden sm:mx-28"
                }
            >
                <div className="space-y-1 pb-3 pt-2">
                    <ResponsiveNavLink
                        href={route("home")}
                        active={route().current("home")}
                    >
                        Home
                    </ResponsiveNavLink>
                    <ResponsiveNavLink
                        href={route("dashboard")}
                        active={route().current("dashboard")}
                    >
                        Electronics
                    </ResponsiveNavLink>
                    <ResponsiveNavLink
                        href={route("dashboard")}
                        active={route().current("dashboard")}
                    >
                        Fashion
                    </ResponsiveNavLink>
                    <ResponsiveNavLink
                        href={route("dashboard")}
                        active={route().current("dashboard")}
                    >
                        Personal Care
                    </ResponsiveNavLink>
                    <ResponsiveNavLink
                        href={route("dashboard")}
                        active={route().current("dashboard")}
                    >
                        Living
                    </ResponsiveNavLink>
                </div>

                <div className="border-t border-gray-200 pb-1 pt-4">
                    <div className="px-4">
                        <div className="text-base font-medium text-gray-800">
                            {user.name}
                        </div>
                        <div className="text-sm font-medium text-gray-500">
                            {user.email}
                        </div>
                    </div>

                    <div className="mt-3 space-y-1">
                        <ResponsiveNavLink href={route("profile.edit")}>
                            Profile
                        </ResponsiveNavLink>
                        <ResponsiveNavLink href={route("profile.edit")}>
                            Favourites
                        </ResponsiveNavLink>
                        <ResponsiveNavLink href={route("profile.edit")}>
                            Shopping Cart
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            method="post"
                            href={route("logout")}
                            as="button"
                        >
                            Log Out
                        </ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>
    );
}
