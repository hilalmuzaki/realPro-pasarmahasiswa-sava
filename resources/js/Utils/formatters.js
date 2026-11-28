/**
 * Format numeric price into RP123.456 notation.
 */
export function formatPrice(price) {
    return (
        "RP" +
        Number(price).toLocaleString("id-ID", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        })
    );
}

/**
 * Parse a JSON or string user address into a readable single-line string.
 */
export function formatAddress(address) {
    if (!address) {
        return "(address not set)";
    }

    let parsed = address;

    if (typeof address === "string") {
        try {
            parsed = JSON.parse(address);
        } catch {
            return address || "(address not set)";
        }
    }

    if (typeof parsed === "object" && parsed !== null) {
        const formatted = [
            parsed.detail,
            parsed.village,
            parsed.district,
            parsed.city,
            parsed.province,
        ]
            .filter(Boolean)
            .join(", ");

        return formatted || "(address not set)";
    }

    return "(address not set)";
}
