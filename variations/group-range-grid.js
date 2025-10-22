wp.domReady( function() {
    wp.blocks.registerBlockVariation(
        'core/group',
        {
            name: 'group-range-grid',
            title: 'RANGÉ &#8211; AVEC BOUTON',
            description: '',
            keywords: ["group","range","bouton","grid"],
            icon: "align-right",
            category: 'text',
            attributes: {
    "metadata": {
        "name": "Rangé Grid"
    },
    "className": "group-range-grid",
    "style": {
        "spacing": {
            "blockGap": "var:preset|spacing|7"
        }
    },
    "layout": {
        "type": "flex",
        "flexWrap": "nowrap",
        "verticalAlignment": "bottom",
        "justifyContent": "space-between"
    }
},
            innerBlocks: [
    [
        "core/group",
        {
            "style": {
                "spacing": {
                    "blockGap": "var:preset|spacing|4"
                }
            },
            "layout": {
                "type": "constrained"
            }
        },
        [
            [
                "core/heading",
                []
            ],
            [
                "core/group",
                {
                    "layout": {
                        "type": "constrained",
                        "contentSize": "760px"
                    }
                },
                [
                    [
                        "core/paragraph",
                        {
                            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat…"
                        }
                    ]
                ]
            ]
        ]
    ],
    [
        "core/buttons",
        {
            "layout": {
                "type": "flex",
                "verticalAlignment": "bottom"
            }
        },
        [
            [
                "core/button",
                {
                    "className": "is-style-with-arrow"
                }
            ]
        ]
    ]
],
            example: { attributes: {
    "metadata": {
        "name": "Rangé Grid"
    },
    "className": "group-range-grid",
    "style": {
        "spacing": {
            "blockGap": "var:preset|spacing|7"
        }
    },
    "layout": {
        "type": "flex",
        "flexWrap": "nowrap",
        "verticalAlignment": "bottom",
        "justifyContent": "space-between"
    }
}, innerBlocks: [
    {
        "name": "core/group",
        "attributes": {
            "style": {
                "spacing": {
                    "blockGap": "var:preset|spacing|4"
                }
            },
            "layout": {
                "type": "constrained"
            }
        },
        "innerBlocks": [
            {
                "name": "core/heading",
                "attributes": {
                    "content": "Lorem"
                }
            },
            {
                "name": "core/group",
                "attributes": {
                    "layout": {
                        "type": "constrained",
                        "contentSize": "760px"
                    }
                },
                "innerBlocks": [
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "placeholder": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat…",
                            "content": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat…"
                        }
                    }
                ]
            }
        ]
    },
    {
        "name": "core/buttons",
        "attributes": {
            "layout": {
                "type": "flex",
                "verticalAlignment": "bottom"
            }
        },
        "innerBlocks": [
            {
                "name": "core/button",
                "attributes": {
                    "className": "is-style-with-arrow",
                    "text": "Contactez-nous"
                }
            }
        ]
    }
] },
            scope: ["block","inserter","transform"]
        }
    );
});