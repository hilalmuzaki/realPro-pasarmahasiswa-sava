import PostCard from "@/Components/PostCard";

export default function PostsList({ posts = [] }) {
    return (
        <section className="">
            <div className="div-context-parent-1">
                <h2 className="title-1 text-center font-bold">
                    Get items at low prices here
                </h2>
                <div className="div-grid-cols-235-1">
                    {posts.map((post) => (
                        <PostCard
                            key={post.id}
                            id={post.id}
                            slug={post.slug}
                            thumbnail={post.thumbnail}
                            title={post.title}
                            price={post.price}
                            seller={post.seller}
                        />
                    ))}
                </div>
            </div>
        </section>
    );
}
