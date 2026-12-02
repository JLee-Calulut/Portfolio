/**
 * Centralized site configuration — the single source of truth for
 * site-wide information. Import from here instead of repeating values
 * across components.
 *
 * NOTE: The social URLs below are placeholders. Replace them with your
 * real profiles before deploying.
 */

export const site = {
    name: 'John Lee Calulut',
    fullName: 'John Lee Liberato Calulut',
    role: 'Full-Stack Developer',
    intro: "I'm a Laravel and Vue developer building modern, responsive web applications.",
    email: 'calulut.jlee@gmail.com',

    // Hero portrait. Use a transparent PNG/WebP cutout so it blends into the
    // hero background — drop it at public/images/profile.png (or point this
    // URL anywhere else). A placeholder is shown until the file exists.
    photo: {
        url: '/images/profile.png',
        alt: 'Portrait of John Lee Calulut',
    },

    // Availability badge shown in the hero and contact section.
    availability: {
        label: 'Available for work',
        detail: 'Open to freelance projects and full-time opportunities.',
    },

    // Downloadable résumé (place the file at public/resume.pdf).
    resume: {
        label: 'Download CV',
        url: '/resume.pdf',
    },

    navigation: [
        { id: 'home',           label: 'Home',          icon: 'home' },
        { id: 'about',          label: 'About',         icon: 'user' },
        { id: 'skills',         label: 'Skills',        icon: 'code' },
        { id: 'services',       label: 'Services',      icon: 'briefcase' },
        { id: 'projects',       label: 'Projects',      icon: 'folder' },
        { id: 'experience',     label: 'Experience',    icon: 'clock' },
        { id: 'education',      label: 'Education',     icon: 'book' },
        { id: 'contact',        label: 'Contact',       icon: 'mail' },
    ],

    socials: [
        { label: 'GitHub',   url: 'https://github.com/JLee-Calulut',   icon: 'github' },
        { label: 'LinkedIn', url: 'https://www.linkedin.com/in/john-lee-calulut-7b7222437/',  icon: 'linkedin' },
    ],

    technologies: ['Laravel', 'Vue.js', 'Tailwind CSS', 'PHP', 'JavaScript', 'MySQL'],

    meta: {
        title: 'John Lee Calulut — Full-Stack Developer',
        description:
            'John Lee Calulut — Full-Stack Developer specializing in Laravel, Vue.js and modern responsive web applications.',
    },
};

export default site;
