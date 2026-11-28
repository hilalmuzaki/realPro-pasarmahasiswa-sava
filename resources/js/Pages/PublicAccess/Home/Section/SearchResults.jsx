export default function SearchResults() {
    return (
        <section className="">
            <div className="div-context-parent-1">
                <h2 className="body-1 font-bold">
                    Search result for: ApaYangDicari
                </h2>
                <div className="div-grid-cols-235-1">
                    <PostCard
                        key={post.id}
                        id={post.id}
                        slug={post.slug}
                        thumbnail={post.thumbnail}
                        title={post.title}
                        price={post.price}
                        seller={post.seller}
                    />
                </div>
            </div>
        </section>
    );
}
