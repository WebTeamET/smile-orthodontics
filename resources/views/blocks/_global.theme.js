// Global theme.json styles merged into the generated theme.json.
//
// Intentionally empty (no typography or link colours): WordPress prints global styles *unlayered*,
// so any heading/paragraph size or margin set here would override the Tailwind
// rules in resources/css/base.css (including inside custom blocks) and break the
// Figma sizes. Headings, body copy and rich-text spacing live in base.css only.
export default {};
