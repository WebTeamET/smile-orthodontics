// theme.json styles for the core/button block — matches the Figma pill button
// (Open Sans Bold 16/24, uppercase, 28 × 10 padding, 60px radius, Blue 1).
export default {
  styles: {
    blocks: {
      "core/button": {
        border: {
          radius: "60px",
        },
        color: {
          background: "var(--wp--preset--color--blue-1)",
          text: "var(--wp--preset--color--white)",
        },
        spacing: {
          padding: {
            top: "10px",
            bottom: "10px",
            left: "28px",
            right: "28px",
          },
        },
        typography: {
          fontFamily: "var(--wp--preset--font-family--body)",
          fontSize: "var(--wp--preset--font-size--h5)",
          fontWeight: "700",
          lineHeight: "24px",
          letterSpacing: "0.02em",
          textTransform: "uppercase",
        },
        variations: {
          outline: {
            border: {
              width: "2px",
              color: "var(--wp--preset--color--blue-1)",
            },
            color: {
              background: "transparent",
              text: "var(--wp--preset--color--blue-1)",
            },
          },
        },
      },
    },
    elements: {
      button: {
        border: {
          radius: "60px",
        },
      },
    },
  },
};
