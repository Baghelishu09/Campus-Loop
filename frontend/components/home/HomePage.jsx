import Link from "next/link";

const Homepage = () => {
    return (
        <>
            {/* Hero Section */}
            <section className="py-16 md:py-24 lg:py-32">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                    <div className="inline-flex items-center rounded-full bg-(--color-surface) px-4 py-2 text-sm font-medium text-(--color-primary)">
                        🚀 Built for Students
                    </div>

                    <h1 className="mt-8 text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold leading-tight text-(--color-text)">
                        Buy, Sell & Lend
                        <span className="block text-(--color-primary)">
                            Items on Campus
                        </span>
                    </h1>

                    <p className="max-w-2xl mx-auto mt-6 text-base sm:text-lg text-(--color-text-secondary)">
                        A platform where students can buy, sell, lend and borrow
                        textbooks, electronics, calculators, notes and more within
                        their campus community.
                    </p>

                    <div className="mt-10 flex flex-col sm:flex-row justify-center gap-4">

                        <Link
                            href="/register"
                            className="h-12 px-6 rounded-xl bg-(--color-primary) text-white font-medium flex items-center justify-center hover:bg-(--color-primary-hover) transition-all duration-200"
                        >
                            Get Started
                        </Link>

                        <button
                            disabled
                            className="h-12 px-6 rounded-xl border border-(--color-border) text-(--color-text-secondary) font-medium cursor-not-allowed opacity-60"
                        >
                            Browse Items
                        </button>

                    </div>

                </div>
            </section>

            {/* Features Section */}
            <section className="py-16 md:py-24 bg-(--color-surface)">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div className="text-center">
                        <h2 className="text-3xl md:text-4xl font-bold text-(--color-text)">
                            Why Campus Loop?
                        </h2>

                        <p className="mt-4 text-(--color-text-secondary)">
                            Everything students need in one place.
                        </p>
                    </div>

                    <div className="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                        <div className="bg-white rounded-2xl border border-(--color-border) p-8 hover:shadow-lg transition-all">
                            <div className="text-5xl">📚</div>

                            <h3 className="mt-6 text-xl font-semibold text-(--color-text)">
                                Buy Used Items
                            </h3>

                            <p className="mt-3 text-(--color-text-secondary)">
                                Find affordable textbooks, electronics and everyday
                                essentials from fellow students.
                            </p>
                        </div>

                        <div className="bg-white rounded-2xl border border-(--color-border) p-8 hover:shadow-lg transition-all">
                            <div className="text-5xl">🔄</div>

                            <h3 className="mt-6 text-xl font-semibold text-(--color-text)">
                                Lend & Borrow
                            </h3>

                            <p className="mt-3 text-(--color-text-secondary)">
                                Share resources within your campus community and help
                                others while saving money.
                            </p>
                        </div>

                        <div className="bg-white rounded-2xl border border-(--color-border) p-8 hover:shadow-lg transition-all md:col-span-2 lg:col-span-1">
                            <div className="text-5xl">💬</div>

                            <h3 className="mt-6 text-xl font-semibold text-(--color-text)">
                                Direct Contact
                            </h3>

                            <p className="mt-3 text-(--color-text-secondary)">
                                Connect directly with students through WhatsApp without
                                any middleman.
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            {/* How It Works */}
            <section className="py-16 md:py-24">
                <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div className="text-center">
                        <h2 className="text-3xl md:text-4xl font-bold text-(--color-text)">
                            How It Works
                        </h2>

                        <p className="mt-4 text-(--color-text-secondary)">
                            Get started in just a few simple steps.
                        </p>
                    </div>

                    <div className="mt-14 grid gap-8 md:grid-cols-3">

                        <div className="text-center">
                            <div className="w-14 h-14 mx-auto rounded-full bg-(--color-primary) text-white flex items-center justify-center font-bold text-lg">
                                1
                            </div>

                            <h3 className="mt-5 text-xl font-semibold text-(--color-text)">
                                Create Account
                            </h3>

                            <p className="mt-2 text-(--color-text-secondary)">
                                Sign up using your college details and join the community.
                            </p>
                        </div>

                        <div className="text-center">
                            <div className="w-14 h-14 mx-auto rounded-full bg-(--color-primary) text-white flex items-center justify-center font-bold text-lg">
                                2
                            </div>

                            <h3 className="mt-5 text-xl font-semibold text-(--color-text)">
                                List Your Item
                            </h3>

                            <p className="mt-2 text-(--color-text-secondary)">
                                Upload details about items you want to sell or lend.
                            </p>
                        </div>

                        <div className="text-center">
                            <div className="w-14 h-14 mx-auto rounded-full bg-(--color-primary) text-white flex items-center justify-center font-bold text-lg">
                                3
                            </div>

                            <h3 className="mt-5 text-xl font-semibold text-(--color-text)">
                                Connect & Share
                            </h3>

                            <p className="mt-2 text-(--color-text-secondary)">
                                Contact other students directly and complete the exchange.
                            </p>
                        </div>

                    </div>

                </div>
            </section>
        </>
    );
};

export default Homepage;