import Link from "next/link";

const Navbar = () => {
    return (
        <nav className="sticky top-0 z-50 h-18 border-b border-(--color-border) bg-white/90 backdrop-blur">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">

                {/* Logo */}
                <Link href="/" className="text-2xl font-extrabold">
                    Campus <span className="text-primary">Loop</span>
                </Link>

                {/* Desktop Navigation */}
                <ul className="hidden md:flex items-center lg:gap-8 md:gap-4 text-secondary font-medium">
                    <li>
                        <Link
                            href="/"
                            className="pb-1 border-b-2 border-transparent hover:border-(--color-primary) hover:text-(--color-primary) transition-all duration-200"
                        >
                            Home
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/about"
                            className="pb-1 border-b-2 border-transparent hover:border-(--color-primary) hover:text-(--color-primary) transition-all duration-200"
                        >
                            About
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/how-it-works"
                            className="pb-1 border-b-2 border-transparent hover:border-(--color-primary) hover:text-(--color-primary) transition-all duration-200"
                        >
                            How It Works
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/contact"
                            className="pb-1 border-b-2 border-transparent hover:border-(--color-primary) hover:text-(--color-primary) transition-all duration-200"
                        >
                            Contact
                        </Link>
                    </li>
                </ul>

                {/* Desktop Buttons */}
                <div className="hidden md:flex items-center gap-3">
                    <button className="h-11 px-5 rounded-xl border border-(--color-primary) text-(--color-primary) font-medium hover:bg-(--color-primary) hover:text-white hover:cursor-pointer transition-all duration-200">
                        Login
                    </button>
                    <button className="h-11 px-5 rounded-xl bg-(--color-primary) text-white font-medium hover:bg-(--color-primary-hover) hover:cursor-pointer transition-all duration-200">
                        Register
                    </button>
                </div>

                {/* Mobile Menu Button */}
                <button className="md:hidden text-primary text-2xl">
                    ☰
                </button>

            </div>
        </nav>
    );
};

export default Navbar;