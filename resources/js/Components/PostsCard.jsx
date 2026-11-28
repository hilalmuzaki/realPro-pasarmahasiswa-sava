export default function PostsCard() {
    return (
        <div className="card_post-parent-1">
            <img
                src={thumbnail}
                className="aspect-[4/5] w-full rounded-t-2xl object-cover object-center lg:rounded-t-3xl"
                alt={title} title={title}
            />
            <div className="card_post-text_area-1">
                <div className="div-context-no_gap-1">
                    <h3 className="body-1">{title}</h3>
                    <p className="body-1 font-bold">RP{price}</p>
                </div>
            </div>
        </div>
    );
}
