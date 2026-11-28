import ApplicationLogo from "@/Components/ApplicationLogo";
import CTAPrimaryButton from "@/Components/CTAPrimaryButton";
import Dropdown from "@/Components/Dropdown";
import NavLink from "@/Components/NavLink";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink";
import SearchAutocompleteInput from "@/Components/SearchAutocompleteInput";
import { Link, router, usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";
import { HeartIcon, ShoppingCartIcon } from "@heroicons/react/24/outline";
import {
    HeartIcon as HeartIconSolid,
    ShoppingCartIcon as ShoppingCartIconSolid,
} from "@heroicons/react/24/solid";

const categories = ["Electronics", "Fashion", "Personal Care", "Living"];

export default function Primary() {
    const page = usePage();
    const user = page.props.auth?.user;
    const favouritesCount = page.props.auth?.favouritesCount ?? 0;
    const cartCount = page.props.auth?.cartCount ?? 0;
    const filters = page.props.filters ?? {};
    const isFavouritesActive = route().current("favourites");
    const isCartActive = route().current("cart");
    const [showingNavigationDropdown, setShowingNavigationDropdown] =
        useState(false);
    const [searchTerm, setSearchTerm] = useState(filters.query ?? "");
    const [region, setRegion] = useState(filters.region ?? "");
    const [dismissSignal, setDismissSignal] = useState(0);

    useEffect(() => {
        setSearchTerm(filters.query ?? "");
        setRegion(filters.region ?? "");
    }, [filters.query, filters.region]);

    const runSearch = (queryValue, regionValue) => {
        setDismissSignal((count) => count + 1);
        router.get(
            route("search"),
            { query: queryValue.trim(), region: regionValue.trim() },
            { preserveScroll: false },
        );
    };

    const submitSearch = (event) => {
        event.preventDefault();
        runSearch(searchTerm, region);
    };

    const chooseSuggestion = (suggestion) => {
        setSearchTerm(suggestion);
        runSearch(suggestion, region);
    };

    const chooseRegion = (suggestion) => {
        setRegion(suggestion);
        runSearch(searchTerm, suggestion);
    };

    const categoryHref = (category) => route("search", { category });
    const isCategoryActive = (category) =>
        route().current("search") && filters.category === category;

    return (
        <nav className="fixed z-[999990] w-full border-b border-black1/10 bg-white1">
            <div className="border px-4 sm:px-28 lg:px-36">
                <div className="flex justify-between">
                    <div className="flex">
                        <div className="flex shrink-0 items-center">
                            <Link href={route("home")} className="bg-white1/10 my-3">
                                <ApplicationLogo className="flex w-16 sm:w-[72px] lg:w-[92px] h-auto" />
                            </Link>
                        </div>

                        <div className="hidden items-center sm:-my-px sm:ms-10 lg:flex">
                            {categories.map((category) => (
                                <NavLink
                                    key={category}
                                    href={categoryHref(category)}
                                    active={isCategoryActive(category)}
                                >
                                    {category}
                                </NavLink>
                            ))}
                        </div>
                    </div>

                    {user && (
                        <div className="hidden lg:ms-6 lg:flex lg:items-center">
                            <div className="relative ms-3 flex items-center gap-3">
                                <div className="flex items-center gap-1">
                                    <Link
                                        href={route("favourites")}
                                        title="Favourites"
                                        aria-label="Favourites"
                                        className={`nav-button-icon-parent relative inline-flex ${
                                            isFavouritesActive
                                                ? "bg-secondary text-black1"
                                                : "text-black1"
                                        }`}
                                    >
                                        {isFavouritesActive ? (
                                            <HeartIconSolid
                                                className="nav-button-icon-child text-red1"
                                                title="Favourites"
                                            />
                                        ) : (
                                            <HeartIcon
                                                className="nav-button-icon-child"
                                                title="Favourites"
                                            />
                                        )}
                                        {favouritesCount > 0 && (
                                            <span className="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] font-bold leading-none text-white1">
                                                {favouritesCount > 99
                                                    ? "99+"
                                                    : favouritesCount}
                                            </span>
                                        )}
                                    </Link>
                                    <Link
                                        href={route("cart")}
                                        title="Shopping Cart"
                                        aria-label="Shopping Cart"
                                        className={`nav-button-icon-parent relative inline-flex ${
                                            isCartActive
                                                ? "bg-secondary text-black1"
                                                : "text-black1"
                                        }`}
                                    >
                                        {isCartActive ? (
                                            <ShoppingCartIconSolid
                                                className="nav-button-icon-child text-primary"
                                                title="Shopping Cart"
                                            />
                                        ) : (
                                            <ShoppingCartIcon
                                                className="nav-button-icon-child"
                                                title="Shopping Cart"
                                            />
                                        )}
                                        {cartCount > 0 && (
                                            <span className="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] font-bold leading-none text-white1">
                                                {cartCount > 99
                                                    ? "99+"
                                                    : cartCount}
                                            </span>
                                        )}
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
                                        <Dropdown.Link
                                            href={route("profile.edit")}
                                        >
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
                                    href="/seller"
                                    className="parent-cta-2 font-bold text-sm"
                                >
                                    Sell Products
                                </Link>
                            </div>
                        </div>
                    )}

                    <div className="-me-2 flex items-center lg:hidden">
                        <button
                            onClick={() =>
                                setShowingNavigationDropdown(
                                    (previousState) => !previousState,
                                )
                            }
                            className="inline-flex items-center justify-center rounded-md p-2 text-black1 transition duration-150 ease-in-out hover:bg-white1 focus:bg-white1 focus:outline-none"
                            aria-label="Toggle navigation"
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

                <form
                    onSubmit={submitSearch}
                    className="mb-3 flex items-start justify-between gap-2"
                >
                    <div className="grid w-full grid-cols-1 items-start gap-2 sm:grid-cols-3">
                        <SearchAutocompleteInput
                            containerClassName="sm:col-span-2"
                            value={searchTerm}
                            onChange={setSearchTerm}
                            onSelectSuggestion={chooseSuggestion}
                            routeName="search.suggestions"
                            placeholder="Search for items here"
                            ariaLabel="Search posts"
                            errorMessage="Search suggestions could not be loaded."
                            dismissSignal={dismissSignal}
                        />

                        <div className="w-full h-fit hidden sm:block">
                            <SearchAutocompleteInput
                                value={region}
                                onChange={setRegion}
                                onSelectSuggestion={chooseRegion}
                                routeName="search.region-suggestions"
                                placeholder="Region"
                                ariaLabel="Region"
                                errorMessage="Region suggestions could not be loaded."
                                dismissSignal={dismissSignal}
                            />
                        </div>
                    </div>
                    <div className="w-fit h-fit hidden lg:block">
                        <CTAPrimaryButton type="submit" className="shrink-0">
                            Search
                        </CTAPrimaryButton>
                    </div>
                </form>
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
                    {categories.map((category) => (
                        <ResponsiveNavLink
                            key={category}
                            href={categoryHref(category)}
                            active={isCategoryActive(category)}
                        >
                            {category}
                        </ResponsiveNavLink>
                    ))}
                    <ResponsiveNavLink href="/seller">
                        Sell Products
                    </ResponsiveNavLink>
                </div>

                {user && (
                    <div className="border-t border-black1/10 pb-1 pt-4">
                        <div className="px-4">
                            <div className="text-base font-medium text-black1">
                                {user.name}
                            </div>
                            <div className="text-sm font-medium text-black1/60">
                                {user.email}
                            </div>
                        </div>

                        <div className="mt-3 space-y-1">
                            <ResponsiveNavLink href={route("profile.edit")}>
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                href={route("favourites")}
                                active={isFavouritesActive}
                            >
                                <span className="flex items-center justify-between gap-2">
                                    <span>Favourites</span>
                                    {favouritesCount > 0 && (
                                        <span className="inline-flex items-center justify-center rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-white1">
                                            {favouritesCount}
                                        </span>
                                    )}
                                </span>
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                href={route("cart")}
                                active={isCartActive}
                            >
                                <span className="flex items-center justify-between gap-2">
                                    <span>Shopping Cart</span>
                                    {cartCount > 0 && (
                                        <span className="inline-flex items-center justify-center rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-white1">
                                            {cartCount}
                                        </span>
                                    )}
                                </span>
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
                )}
            </div>
        </nav>
    );
}
