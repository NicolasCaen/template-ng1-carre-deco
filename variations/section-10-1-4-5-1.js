wp.domReady( function() {
    wp.blocks.registerBlockVariation(
        'core/group',
        {
            name: 'Section 10 | 1 | 4.5 | 1',
            title: 'Section 10 | 1 | 4.5 | 1',
            description: 'padding : 10rem 1rem 4.5rem 1rem;',
            keywords: ["pixelea","section","group"],
            icon: wp.element.createElement('span', { dangerouslySetInnerHTML: { __html: "<svg stroke-linejoin=\"round\"  stroke-linecap=\"round\"  viewBox=\"0 0 24 24\"  fill=\"currentColor\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\">\n <g id=\"style=fill\" transform=\"translate(44.263 .18533)\">\n  <g id=\"attach\">\n   <path d=\"m-38.241 0.81938c-2.9001 0-5.2349 2.3348-5.2349 5.2349v11.939c0 2.9001 2.3348 5.2349 5.2349 5.2349h11.939c2.9001 0 5.2349-2.3348 5.2349-5.2349v-11.939c0-2.9001-2.3348-5.2349-5.2349-5.2349h-11.939zm-0.62695 5.8901h13.193c1.8631 0 3.3629 1.4998 3.3629 3.3629v6.9029c0 1.8631-1.4998 3.363-3.3629 3.363h-13.193c-1.8631 0-3.363-1.4999-3.363-3.363v-6.9029c0-1.8631 1.4999-3.3629 3.363-3.3629z\" fill=\"currentColor\" fill-rule=\"evenodd\" stroke-width=\".03\" />\n  </g>\n </g>\n</svg>" } }),
            category: 'layout',
            attributes: {
    "metadata": {
        "name": "Section 10 | 1 | 4.5 | 1"
    },
    "align": "full",
    "className": "section-10-1-4_5-1",
    "style": {
        "spacing": {
            "padding": {
                "top": "var:preset|spacing|9",
                "bottom": "var:preset|spacing|7",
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
    "metadata": {
        "name": "Section 10 | 1 | 4.5 | 1"
    },
    "align": "full",
    "className": "section-10-1-4_5-1",
    "style": {
        "spacing": {
            "padding": {
                "top": "var:preset|spacing|9",
                "bottom": "var:preset|spacing|7",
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
            "content": ""
        }
    }
] },
            scope: ["transform","inserter"]
        }
    );
});