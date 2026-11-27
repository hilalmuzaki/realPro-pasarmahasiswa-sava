export default function PostsList() {
    return (
        <section className="">
            <div className="div-context-parent-1">
                <h2 className="title-1 font-bold text-center">
                    Get items at low prices here
                </h2>
                <div className="div-grid-cols-245-1">
                    <div className="card_post-parent-1">
                        <img
                            src="/images/contoh.jpeg"
                            className="aspect-[4/5] w-full rounded-t-2xl object-cover object-center lg:rounded-t-3xl"
                            alt="Contoh produk"
                        />
                        <div className="card_post-text_area-1">
                            <div className="div-context-no_gap-1">
                                <h3 className="body-1">Title here</h3>
                                <p className="body-1 font-bold">RP999.999</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
