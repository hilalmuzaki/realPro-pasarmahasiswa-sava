export default function ApplicationLogo({ className = "", ...props }) {
    return (
        <img
            {...props}
            src="/images/logo-pasar-mahasiswa.webp"
            title="Pasar Mahasiswa"
            alt="Pasar Mahasiswa"
            className={className}
        />
    );
}
