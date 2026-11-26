/**
 * Tailwind config – design tokens copied verbatim from the Google Stitch export (DESIGN.md).
 * Rebuild CSS after editing templates:  npm install  &&  npm run build
 */
module.exports = {
  "content": [
    "./*.php",
    "./inc/**/*.php",
    "./template-parts/**/*.php",
    "./woocommerce/**/*.php",
    "./page-templates/**/*.php",
    "./assets/js/*.js"
  ],
  "safelist": [{ pattern: /^(woocommerce|wc-|select2|star-rating|stock|onsale|payment_box|order-again|blockUI|added_to_cart|showcoupon|showlogin|amount|required|optional|screen-reader-text|elementor|mh-)/ }, "col-span-3", "col-span-4", "col-span-6", "lg:grid-cols-3", "lg:grid-cols-4", "xl:grid-cols-3", "xl:grid-cols-4", "md:grid-cols-2", "md:grid-cols-3", "grid-cols-1", "grid-cols-2", "lg:col-span-3", "lg:col-span-4", "lg:col-span-6", "lg:col-span-8", "lg:col-span-9"],
  "darkMode": "class",
  "theme": {
    "extend": {
      "borderRadius": {
        "DEFAULT": "0.125rem",
        "full": "0.75rem",
        "lg": "0.25rem",
        "xl": "0.5rem"
      },
      "colors": {
        "background": "#fcf9f8",
        "error": "#ba1a1a",
        "error-container": "#ffdad6",
        "inverse-on-surface": "#f3f0ef",
        "inverse-primary": "#ffb3b4",
        "inverse-surface": "#313030",
        "on-background": "#1c1b1b",
        "on-error": "#ffffff",
        "on-error-container": "#93000a",
        "on-primary": "#ffffff",
        "on-primary-container": "#fa888e",
        "on-primary-fixed": "#40000b",
        "on-primary-fixed-variant": "#7e2931",
        "on-secondary": "#ffffff",
        "on-secondary-container": "#785a1a",
        "on-secondary-fixed": "#261900",
        "on-secondary-fixed-variant": "#5d4201",
        "on-surface": "#1c1b1b",
        "on-surface-variant": "#554242",
        "on-tertiary": "#ffffff",
        "on-tertiary-container": "#b1a99c",
        "on-tertiary-fixed": "#1f1b13",
        "on-tertiary-fixed-variant": "#4b463c",
        "outline": "#887272",
        "outline-variant": "#dbc0c0",
        "primary": "#550815",
        "primary-container": "#732029",
        "primary-fixed": "#ffdada",
        "primary-fixed-dim": "#ffb3b4",
        "secondary": "#775a19",
        "secondary-container": "#fed488",
        "secondary-fixed": "#ffdea5",
        "secondary-fixed-dim": "#e9c176",
        "surface": "#fcf9f8",
        "surface-bright": "#fcf9f8",
        "surface-container": "#f0eded",
        "surface-container-high": "#eae7e7",
        "surface-container-highest": "#e5e2e1",
        "surface-container-low": "#f6f3f2",
        "surface-container-lowest": "#ffffff",
        "surface-dim": "#dcd9d9",
        "surface-tint": "#9d4047",
        "surface-variant": "#e5e2e1",
        "tertiary": "#2d281f",
        "tertiary-container": "#433e34",
        "tertiary-fixed": "#eae1d3",
        "tertiary-fixed-dim": "#cec5b8",
        "charcoal-muted": "#5A5652",
        "champagne-border": "#E5DCCE",
        "pure-white": "#FFFFFF",
        "antique-gold-light": "#EAD8B3",
        "warm-ivory": "#FDFBF7",
        "antique-gold-deep": "#9F7A34",
        "maroon-dark": "#4E1219"
      },
      "fontFamily": {
        "body-lg": [
          "Plus Jakarta Sans"
        ],
        "body-md": [
          "Plus Jakarta Sans"
        ],
        "body-sm": [
          "Plus Jakarta Sans"
        ],
        "display-lg": [
          "Playfair Display"
        ],
        "display-lg-mobile": [
          "Playfair Display"
        ],
        "headline-lg": [
          "Playfair Display"
        ],
        "headline-lg-mobile": [
          "Playfair Display"
        ],
        "headline-md": [
          "Playfair Display"
        ],
        "headline-md-mobile": [
          "Playfair Display"
        ],
        "headline-sm": [
          "Playfair Display"
        ],
        "label-lg": [
          "Plus Jakarta Sans"
        ],
        "label-md": [
          "Plus Jakarta Sans"
        ],
        "label-sm": [
          "Plus Jakarta Sans"
        ],
        "title-lg": [
          "Plus Jakarta Sans"
        ],
        "title-md": [
          "Plus Jakarta Sans"
        ],
        "label-caps": [
          "Plus Jakarta Sans"
        ],
        "display-hero-mobile": [
          "Playfair Display"
        ],
        "price-lg": [
          "Plus Jakarta Sans"
        ],
        "headline-xl-mobile": [
          "Playfair Display"
        ],
        "price-sm": [
          "Plus Jakarta Sans"
        ],
        "headline-xl": [
          "Playfair Display"
        ],
        "display-hero": [
          "Playfair Display"
        ],
        "cinzel": [
          "Cinzel",
          "serif"
        ],
        "cormorant": [
          "Cormorant Garamond",
          "serif"
        ]
      },
      "fontSize": {
        "body-lg": [
          "18px",
          {
            "lineHeight": "28px",
            "fontWeight": "400"
          }
        ],
        "body-md": [
          "15px",
          {
            "lineHeight": "24px",
            "fontWeight": "400"
          }
        ],
        "body-sm": [
          "13px",
          {
            "lineHeight": "20px",
            "fontWeight": "400"
          }
        ],
        "display-lg": [
          "56px",
          {
            "fontWeight": "400",
            "letterSpacing": "-0.01em",
            "lineHeight": "68px"
          }
        ],
        "display-lg-mobile": [
          "36px",
          {
            "fontWeight": "400",
            "letterSpacing": "0em",
            "lineHeight": "44px"
          }
        ],
        "headline-lg": [
          "30px",
          {
            "lineHeight": "40px",
            "fontWeight": "500"
          }
        ],
        "headline-lg-mobile": [
          "28px",
          {
            "fontWeight": "400",
            "letterSpacing": "0em",
            "lineHeight": "36px"
          }
        ],
        "headline-md": [
          "24px",
          {
            "lineHeight": "32px",
            "fontWeight": "600"
          }
        ],
        "headline-md-mobile": [
          "22px",
          {
            "fontWeight": "500",
            "lineHeight": "30px"
          }
        ],
        "headline-sm": [
          "20px",
          {
            "lineHeight": "28px",
            "fontWeight": "600"
          }
        ],
        "label-lg": [
          "13px",
          {
            "fontWeight": "600",
            "letterSpacing": "0.08em",
            "lineHeight": "18px"
          }
        ],
        "label-md": [
          "14px",
          {
            "lineHeight": "20px",
            "letterSpacing": "0.02em",
            "fontWeight": "500"
          }
        ],
        "label-sm": [
          "10px",
          {
            "fontWeight": "700",
            "letterSpacing": "0.16em",
            "lineHeight": "14px"
          }
        ],
        "title-lg": [
          "18px",
          {
            "fontWeight": "600",
            "letterSpacing": "0.01em",
            "lineHeight": "26px"
          }
        ],
        "title-md": [
          "15px",
          {
            "fontWeight": "600",
            "letterSpacing": "0.02em",
            "lineHeight": "22px"
          }
        ],
        "label-caps": [
          "11px",
          {
            "lineHeight": "16px",
            "letterSpacing": "0.14em",
            "fontWeight": "600"
          }
        ],
        "display-hero-mobile": [
          "36px",
          {
            "lineHeight": "44px",
            "letterSpacing": "0em",
            "fontWeight": "400"
          }
        ],
        "price-lg": [
          "20px",
          {
            "lineHeight": "28px",
            "fontWeight": "600"
          }
        ],
        "headline-xl-mobile": [
          "28px",
          {
            "lineHeight": "36px",
            "letterSpacing": "0em",
            "fontWeight": "500"
          }
        ],
        "price-sm": [
          "15px",
          {
            "lineHeight": "22px",
            "fontWeight": "600"
          }
        ],
        "headline-xl": [
          "40px",
          {
            "lineHeight": "52px",
            "letterSpacing": "0em",
            "fontWeight": "500"
          }
        ],
        "display-hero": [
          "56px",
          {
            "lineHeight": "68px",
            "letterSpacing": "-0.01em",
            "fontWeight": "400"
          }
        ]
      },
      "spacing": {
        "gutter": "1.5rem",
        "gutter-mobile": "1rem",
        "margin": "1.25rem",
        "margin-mobile": "1.25rem",
        "space-lg": "1.75rem",
        "space-md": "1rem",
        "space-sm": "0.5rem",
        "space-xl": "3rem",
        "space-xs": "0.25rem",
        "margin-tablet": "2.5rem",
        "gutter-desktop": "2.5rem",
        "margin-desktop": "5rem",
        "space-2xl": "5rem"
      }
    }
  },
  plugins: [require("@tailwindcss/forms"), require("@tailwindcss/container-queries")],
}
