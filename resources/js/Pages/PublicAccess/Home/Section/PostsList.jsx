import PostCard from "@/Components/PostCard";

export default function PostsList() {
    return (
        <section className="">
            <div className="div-context-parent-1">
                <h2 className="title-1 font-bold text-center">
                    Get items at low prices here
                </h2>
                <div className="div-grid-cols-235-1">
                    <PostCard />
                </div>
            </div>
        </section>
    );
}
