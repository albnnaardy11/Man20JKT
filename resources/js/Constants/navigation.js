export const PUBLIC_NAVIGATION = [
    { label: 'Beranda', href: '/' },
    { label: 'Tentang', items: [
        { label: 'Profil Madrasah', href: '/profil' },
        { label: 'Kontak', href: '/kontak' },
    ] },
    { label: 'Akademik', items: [
        { label: 'Program Unggulan', href: '/program-unggulan' },
        { label: 'Informasi Akademik', href: '/akademik' },
    ] },
    { label: 'Informasi', items: [
        { label: 'Berita', href: '/informasi/berita' },
        { label: 'Pengumuman', href: '/informasi/pengumuman' },
        { label: 'Agenda', href: '/informasi/agenda' },
        { label: 'Prestasi', href: '/informasi/prestasi' },
        { label: 'Galeri', href: '/informasi/galeri' },
    ] },
    { label: 'Layanan', items: [
        { label: 'Layanan Madrasah', href: '/layanan' },
        { label: 'PPDB', href: '/ppdb' },
    ] },
];

export const ADMIN_NAVIGATION = [
    { label: 'Dashboard', href: '/admin' },
    { label: 'Profil', href: '/admin/profil' },
    { label: 'Berita', href: '/admin/berita' },
    { label: 'Pengumuman', href: '/admin/pengumuman' },
    { label: 'Agenda', href: '/admin/agenda' },
    { label: 'Prestasi', href: '/admin/prestasi' },
    { label: 'Galeri', href: '/admin/galeri' },
    { label: 'Guru', href: '/admin/guru' },
    { label: 'Fasilitas', href: '/admin/fasilitas' },
    { label: 'Akademik', href: '/admin/akademik' },
    { label: 'PPDB', href: '/admin/ppdb' },
    { label: 'Media', href: '/admin/media' },
    { label: 'Menu', href: '/admin/menu' },
    { label: 'Pengguna', href: '/admin/pengguna' },
    { label: 'Pengaturan', href: '/admin/pengaturan' },
];
