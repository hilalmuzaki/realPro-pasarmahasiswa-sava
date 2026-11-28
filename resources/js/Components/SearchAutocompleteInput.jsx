import TextInput from "@/Components/TextInput";
import { useEffect, useState } from "react";

export default function SearchAutocompleteInput({
    value,
    onChange,
    onSelectSuggestion,
    routeName,
    placeholder,
    ariaLabel,
    errorMessage,
    dismissSignal = 0,
    containerClassName = "",
}) {
    const [isActive, setIsActive] = useState(false);
    const [suggestions, setSuggestions] = useState([]);
    const [suggestionError, setSuggestionError] = useState("");

    useEffect(() => {
        if (dismissSignal > 0) {
            setIsActive(false);
            setSuggestions([]);
            setSuggestionError("");
        }
    }, [dismissSignal]);

    useEffect(() => {
        const query = value.trim();

        if (!isActive || !query) {
            setSuggestions([]);
            setSuggestionError("");
            return undefined;
        }

        const controller = new AbortController();
        const timeout = window.setTimeout(() => {
            fetch(route(routeName, { query }), {
                headers: { Accept: "application/json" },
                signal: controller.signal,
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error(errorMessage);
                    }

                    return response.json();
                })
                .then((results) => {
                    setSuggestions(results);
                    setSuggestionError("");
                })
                .catch((error) => {
                    if (controller.signal.aborted) {
                        return;
                    }

                    console.error(error);
                    setSuggestions([]);
                    setSuggestionError(errorMessage);
                });
        }, 250);

        return () => {
            window.clearTimeout(timeout);
            controller.abort();
        };
    }, [value, isActive, routeName, errorMessage]);

    const handleSelect = (suggestion) => {
        setIsActive(false);
        setSuggestions([]);
        setSuggestionError("");
        onSelectSuggestion(suggestion);
    };

    const showDropdown =
        isActive && (suggestions.length > 0 || Boolean(suggestionError));

    return (
        <div
            className={`relative ${containerClassName}`}
            onBlur={(event) => {
                if (!event.currentTarget.contains(event.relatedTarget)) {
                    setIsActive(false);
                }
            }}
        >
            <TextInput
                className="w-full border-black1/30"
                placeholder={placeholder}
                value={value}
                onFocus={() => setIsActive(true)}
                onChange={(event) => {
                    setIsActive(true);
                    onChange(event.target.value);
                }}
                onKeyDown={(event) => {
                    if (event.key === "Escape") {
                        setIsActive(false);
                    }
                }}
                autoComplete="off"
                aria-label={ariaLabel}
                aria-expanded={showDropdown}
            />
            {showDropdown && (
                <div className="absolute left-0 right-0 top-full z-50 mt-1 overflow-hidden rounded-xl border border-black1/20 bg-white1 shadow-lg">
                    {suggestionError ? (
                        <p className="px-4 py-3 text-sm text-red1">
                            {suggestionError}
                        </p>
                    ) : (
                        suggestions.map((suggestion) => (
                            <button
                                key={suggestion}
                                type="button"
                                className="block w-full px-4 py-3 text-left text-sm text-black1 hover:bg-primary hover:text-white1"
                                onMouseDown={(event) => event.preventDefault()}
                                onClick={() => handleSelect(suggestion)}
                            >
                                {suggestion}
                            </button>
                        ))
                    )}
                </div>
            )}
        </div>
    );
}
