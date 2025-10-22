wp.domReady( function() {
    wp.blocks.registerBlockVariation(
        'core/group',
        {
            name: 'text-only',
            title: 'variation Text only',
            description: '',
            keywords: ["section","texte","pixelea"],
            icon: "editor-justify",
            category: 'text',
            attributes: {
    "metadata": {
        "name": "Text Only"
    },
    "className": "text-only",
    "style": {
        "spacing": {
            "blockGap": "var:preset|spacing|3"
        }
    },
    "layout": {
        "type": "constrained"
    }
},
            innerBlocks: [
    [
        "core/heading",
        {
            "style": {
                "spacing": {
                    "margin": {
                        "bottom": "var:preset|spacing|4",
                        "top": "var:preset|spacing|4"
                    }
                },
                "typography": {
                    "fontSize": "2.5rem"
                }
            }
        }
    ],
    [
        "core/paragraph",
        {
            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor…"
        }
    ],
    [
        "core/paragraph",
        []
    ]
],
            example: { attributes: {
    "metadata": {
        "name": "Text Only"
    },
    "className": "text-only",
    "style": {
        "spacing": {
            "blockGap": "var:preset|spacing|3"
        }
    },
    "layout": {
        "type": "constrained"
    }
}, innerBlocks: [
    {
        "name": "core/heading",
        "attributes": {
            "style": {
                "spacing": {
                    "margin": {
                        "bottom": "var:preset|spacing|4",
                        "top": "var:preset|spacing|4"
                    }
                },
                "typography": {
                    "fontSize": "2.5rem"
                }
            },
            "content": "Titre"
        }
    },
    {
        "name": "core/paragraph",
        "attributes": {
            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor…",
            "content": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor…"
        }
    },
    {
        "name": "core/paragraph",
        "attributes": {
            "content": ""
        }
    }
] },
            scope: ["transform","inserter"]
        }
    );
});