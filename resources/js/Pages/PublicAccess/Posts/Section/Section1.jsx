import { useState } from "react";

export default function Section1({ thumbnail, photos = [] }) {
    const allPhotos = [thumbnail, ...photos].filter(Boolean);
    const [activeIndex, setActiveIndex] = useState(0);

    return (
        <div className="w-full">
            {/* Main displayed photo */}
            <div className="w-full overflow-hidden rounded-2xl bg-black1">
                <img
                    src={allPhotos[activeIndex]}
                    alt={`Photo ${activeIndex + 1}`}
                    className="aspect-[4/3] w-full object-cover object-center"
                />
            </div>

            {/* Thumbnails strip (only shown if more than 1 photo) */}
            {allPhotos.length > 1 && (
                <div className="mt-3 flex gap-2 overflow-x-auto">
                    {allPhotos.map((photo, index) => (
                        <button
                            key={index}
                            onClick={() => setActiveIndex(index)}
                            className={`flex-shrink-0 overflow-hidden rounded-lg border-2 transition-all ${
                                activeIndex === index
                                    ? "border-primary"
                                    : "border-transparent opacity-60 hover:opacity-100"
                            }`}
                        >
                            <img
                                src={photo}
                                alt={`Thumbnail ${index + 1}`}
                                className="h-16 w-16 object-cover object-center"
                            />
                        </button>
                    ))}
                </div>
            )}
        </div>
    );
}
