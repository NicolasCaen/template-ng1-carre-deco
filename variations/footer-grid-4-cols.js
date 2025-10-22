wp.domReady( function() {
    wp.blocks.registerBlockVariation(
        'core/group',
        {
            name: 'footer-grid-4-cols',
            title: 'Footer grid 4 cols',
            description: 'Footer avec 4 colonnes',
            keywords: ["pixelea","footer","4 cols"],
            icon: wp.element.createElement('span', { dangerouslySetInnerHTML: { __html: "<svg fill=\"none\"  stroke-linejoin=\"round\"  stroke-linecap=\"round\"  viewBox=\"0 0 24 24\"  xmlns=\"http://www.w3.org/2000/svg\">\n  <path fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" d=\"M17,2 L17,22 L17,2 Z M12,2 L12,22 L12,2 Z M7,2 L7,22 L7,2 Z M2,22 L22,22 L22,2 L2,2 L2,22 Z\" />\n</svg>" } }),
            category: 'layout',
            attributes: {
    "align": "full",
    "className": "footer-grid-4-cols",
    "style": {
        "spacing": {
            "padding": {
                "bottom": "var:preset|spacing|5",
                "top": "var:preset|spacing|7",
                "right": "var:preset|spacing|2",
                "left": "var:preset|spacing|2"
            }
        }
    },
    "layout": {
        "type": "constrained",
        "contentSize": "1200px"
    }
},
            innerBlocks: [
    [
        "core/group",
        {
            "className": "footer-grid-4-cols__grid",
            "layout": {
                "type": "grid",
                "columnCount": 4,
                "minimumColumnWidth": null
            }
        },
        [
            [
                "core/group",
                {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|5"
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                [
                    [
                        "core/site-logo",
                        []
                    ],
                    [
                        "core/social-links",
                        {
                            "iconColor": "accent-2",
                            "iconColorValue": "#2B231F",
                            "iconBackgroundColor": "base-3",
                            "iconBackgroundColorValue": "#f8f7f4",
                            "layout": {
                                "type": "flex",
                                "justifyContent": "center"
                            }
                        },
                        [
                            [
                                "core/social-link",
                                {
                                    "service": "linkedin"
                                }
                            ],
                            [
                                "core/social-link",
                                {
                                    "service": "instagram"
                                }
                            ],
                            [
                                "core/social-link",
                                {
                                    "service": "facebook"
                                }
                            ]
                        ]
                    ]
                ]
            ],
            [
                "core/group",
                {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|2"
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                [
                    [
                        "core/paragraph",
                        {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Produits"
                        }
                    ],
                    [
                        "core/navigation",
                        {
                            "ref": 167,
                            "style": {
                                "spacing": {
                                    "blockGap": "0.75rem"
                                }
                            },
                            "fontSize": "m"
                        }
                    ]
                ]
            ],
            [
                "core/group",
                {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|2"
                        },
                        "layout": {
                            "columnSpan": 1,
                            "rowSpan": 1
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                [
                    [
                        "core/paragraph",
                        {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Horaires"
                        }
                    ],
                    [
                        "core/paragraph",
                        {
                            "content": "Lundi - Samedi :"
                        }
                    ],
                    [
                        "core/paragraph",
                        {
                            "content": "9h-12h et 14-18h30"
                        }
                    ],
                    [
                        "core/paragraph",
                        {
                            "content": "Dimanche : Fermé"
                        }
                    ],
                    [
                        "core/buttons",
                        [],
                        [
                            [
                                "core/button",
                                {
                                    "text": "Nous contacter"
                                }
                            ]
                        ]
                    ]
                ]
            ],
            [
                "core/group",
                {
                    "layout": {
                        "type": "constrained"
                    }
                },
                [
                    [
                        "core/paragraph",
                        {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Contact"
                        }
                    ],
                    [
                        "core/paragraph",
                        {
                            "style": {
                                "typography": {
                                    "lineHeight": "1.25"
                                }
                            },
                            "content": "Carré et Déco - Fortin Design6 Rue de la Metallurgie14460 COLOMBELLES02 31 34 40 50"
                        }
                    ]
                ]
            ]
        ]
    ],
    [
        "core/separator",
        []
    ],
    [
        "core/group",
        {
            "layout": {
                "type": "flex",
                "flexWrap": "nowrap",
                "justifyContent": "space-between"
            }
        },
        [
            [
                "core/navigation",
                {
                    "ref": 120,
                    "overlayMenu": "never"
                }
            ],
            [
                "core/paragraph",
                {
                    "content": "© Design &amp; Développement Pixelea - 2025"
                }
            ]
        ]
    ]
],
            example: { attributes: {
    "align": "full",
    "className": "footer-grid-4-cols",
    "style": {
        "spacing": {
            "padding": {
                "bottom": "var:preset|spacing|5",
                "top": "var:preset|spacing|7",
                "right": "var:preset|spacing|2",
                "left": "var:preset|spacing|2"
            }
        }
    },
    "layout": {
        "type": "constrained",
        "contentSize": "1200px"
    }
}, innerBlocks: [
    {
        "name": "core/group",
        "attributes": {
            "className": "footer-grid-4-cols__grid",
            "layout": {
                "type": "grid",
                "columnCount": 4,
                "minimumColumnWidth": null
            }
        },
        "innerBlocks": [
            {
                "name": "core/group",
                "attributes": {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|5"
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                "innerBlocks": [
                    {
                        "name": "core/site-logo",
                        "attributes": []
                    },
                    {
                        "name": "core/social-links",
                        "attributes": {
                            "iconColor": "accent-2",
                            "iconColorValue": "#2B231F",
                            "iconBackgroundColor": "base-3",
                            "iconBackgroundColorValue": "#f8f7f4",
                            "layout": {
                                "type": "flex",
                                "justifyContent": "center"
                            }
                        },
                        "innerBlocks": [
                            {
                                "name": "core/social-link",
                                "attributes": {
                                    "service": "linkedin"
                                }
                            },
                            {
                                "name": "core/social-link",
                                "attributes": {
                                    "service": "instagram"
                                }
                            },
                            {
                                "name": "core/social-link",
                                "attributes": {
                                    "service": "facebook"
                                }
                            }
                        ]
                    }
                ]
            },
            {
                "name": "core/group",
                "attributes": {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|2"
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                "innerBlocks": [
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Produits"
                        }
                    },
                    {
                        "name": "core/navigation",
                        "attributes": {
                            "ref": 167,
                            "style": {
                                "spacing": {
                                    "blockGap": "0.75rem"
                                }
                            },
                            "fontSize": "m"
                        }
                    }
                ]
            },
            {
                "name": "core/group",
                "attributes": {
                    "style": {
                        "spacing": {
                            "blockGap": "var:preset|spacing|2"
                        },
                        "layout": {
                            "columnSpan": 1,
                            "rowSpan": 1
                        }
                    },
                    "layout": {
                        "type": "constrained"
                    }
                },
                "innerBlocks": [
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Horaires"
                        }
                    },
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "content": "Lundi - Samedi :"
                        }
                    },
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "content": "9h-12h et 14-18h30"
                        }
                    },
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "content": "Dimanche : Fermé"
                        }
                    },
                    {
                        "name": "core/buttons",
                        "attributes": [],
                        "innerBlocks": [
                            {
                                "name": "core/button",
                                "attributes": {
                                    "text": "Nous contacter"
                                }
                            }
                        ]
                    }
                ]
            },
            {
                "name": "core/group",
                "attributes": {
                    "layout": {
                        "type": "constrained"
                    }
                },
                "innerBlocks": [
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "placeholder": "Titre",
                            "fontSize": "ml",
                            "content": "Contact"
                        }
                    },
                    {
                        "name": "core/paragraph",
                        "attributes": {
                            "style": {
                                "typography": {
                                    "lineHeight": "1.25"
                                }
                            },
                            "content": "Carré et Déco - Fortin Design6 Rue de la Metallurgie14460 COLOMBELLES02 31 34 40 50"
                        }
                    }
                ]
            }
        ]
    },
    {
        "name": "core/separator",
        "attributes": []
    },
    {
        "name": "core/group",
        "attributes": {
            "layout": {
                "type": "flex",
                "flexWrap": "nowrap",
                "justifyContent": "space-between"
            }
        },
        "innerBlocks": [
            {
                "name": "core/navigation",
                "attributes": {
                    "ref": 120,
                    "overlayMenu": "never"
                }
            },
            {
                "name": "core/paragraph",
                "attributes": {
                    "content": "© Design &amp; Développement Pixelea - 2025"
                }
            }
        ]
    }
] },
            scope: ["block","inserter"]
        }
    );
});