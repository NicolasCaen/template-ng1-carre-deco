wp.domReady( function() {
    wp.blocks.registerBlockVariation(
        'core/group',
        {
            name: 'Section 4.5 | 1 | 7.5 | 1',
            title: 'Section 4.5 | 1 | 7.5 | 1',
            description: 'padding 4.5rem 1rem 7.5rem 1rem;',
            keywords: ["pixelea","section"],
            icon: wp.element.createElement('span', { dangerouslySetInnerHTML: { __html: "<svg stroke-linejoin=\"round\"  stroke-linecap=\"round\"  viewBox=\"0 0 24 24\"  fill=\"currentColor\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\">\n <g id=\"style=fill\" transform=\"translate(44.263 .18533)\">\n  <g id=\"attach\">\n   <path d=\"m-38.241 0.81938c-2.9001 0-5.2349 2.3348-5.2349 5.2349v11.939c0 2.9001 2.3348 5.2349 5.2349 5.2349h11.939c2.9001 0 5.2349-2.3348 5.2349-5.2349v-11.939c0-2.9001-2.3348-5.2349-5.2349-5.2349h-11.939zm-0.7132 3.0359h13.366c1.8153 0 3.2767 1.4614 3.2767 3.2767v6.7259c0 1.8153-1.4614 3.2767-3.2767 3.2767h-13.366c-1.8153 0-3.2767-1.4614-3.2767-3.2767v-6.7259c0-1.8153 1.4614-3.2767 3.2767-3.2767z\" fill=\"currentColor\" fill-rule=\"evenodd\" stroke-width=\".03\" />\n  </g>\n </g>\n</svg>" } }),
            category: 'layout',
            attributes: {
    "align": "full",
    "className": "section-4_5-1-7_5-1",
    "style": {
        "spacing": {
            "padding": {
                "top": "var:preset|spacing|7",
                "bottom": "var:preset|spacing|8",
                "left": "var:preset|spacing|2",
                "right": "var:preset|spacing|2"
            }
        }
    },
    "layout": {
        "type": "constrained",
        "contentSize": "1200px",
        "wideSize": "1440px"
    }
},
            innerBlocks: [
    [
        "core/paragraph",
        {
            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor…"
        }
    ]
],
            example: { attributes: {
    "align": "full",
    "className": "section-4_5-1-7_5-1",
    "style": {
        "spacing": {
            "padding": {
                "top": "var:preset|spacing|7",
                "bottom": "var:preset|spacing|8",
                "left": "var:preset|spacing|2",
                "right": "var:preset|spacing|2"
            }
        }
    },
    "layout": {
        "type": "constrained",
        "contentSize": "1200px",
        "wideSize": "1440px"
    }
}, innerBlocks: [
    {
        "name": "core/paragraph",
        "attributes": {
            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor…",
            "content": "Lorem"
        }
    }
] },
            scope: ["transform","inserter"]
        }
    );
});