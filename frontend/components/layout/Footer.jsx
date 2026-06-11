import Link from "next/link";

const Footer = () => {
  return (
    <footer className="border-t border-(--color-border)">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div className="flex flex-col md:flex-row items-center justify-between gap-4">

          <div>
            <h2 className="text-xl font-extrabold">
              Campus <span className="text-(--color-primary)">Loop</span>
            </h2>

            <p className="text-sm text-(--color-text-secondary) mt-2">
              Buy, Sell & Lend Items on Campus.
            </p>
          </div>

          <ul className="flex flex-wrap justify-center gap-6 text-sm text-(--color-text-secondary)">
            <li>
              <Link href="/">Home</Link>
            </li>

            <li>
              <Link href="/">About</Link>
            </li>

            <li>
              <Link href="/">Contact</Link>
            </li>

            <li>
              <Link href="/">Privacy Policy</Link>
            </li>
          </ul>
        </div>

        <div className="mt-6 pt-6 border-t border-(--color-border) text-center text-sm text-(--color-text-secondary)">
          © {new Date().getFullYear()} Campus Loop. All rights reserved.
        </div>

      </div>
    </footer>
  );
};

export default Footer;