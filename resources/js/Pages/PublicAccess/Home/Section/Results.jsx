export default function Results() {
    return (
        <section className="">
            <div className="div-context-parent-1">
                <div className="div-row-context-child-1">
                    {/* tempat atribut filter */}
                </div>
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
