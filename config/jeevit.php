<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Jeevit International Brand & Contact Details
    |--------------------------------------------------------------------------
    | Centralized configuration to prevent hardcoding throughout views and controllers.
    */
    'company_name' => 'Jeevit International',
    'legal_name' => 'Jeevit International',
    'tagline' => 'Delivering Trust Everytime',
    'sub_tagline' => 'Reliable Logistics. Global Connections. Seamless Delivery.',
    'logo' => '/images/jeevit_logo.jpg',
    'description' => 'Jeevit International delivers dependable freight and logistics solutions designed to move your cargo efficiently across cities, countries, and continents.',

    'contact_email' => env('JEEVIT_CONTACT_EMAIL', 'info@jeevitintl.com'),
    
    'emails' => [
        'primary' => 'kirit@jeevitintl.com',
        'info' => 'info@jeevitintl.com',
        'admin' => 'admin@jeevitintl.com',
    ],

    'phones' => [
        'primary' => '+91 98240 12355',
        'primary_clean' => '+919824012355',
        'secondary' => '+91 98240 77220',
        'secondary_clean' => '+919824077220',
    ],

    'whatsapp' => [
        'number' => env('JEEVIT_WHATSAPP_NUMBER', '+919824012355'),
        'display' => '+91 98240 12355',
        'default_message' => 'Hello Jeevit International, I would like to inquire about your logistics services.',
    ],

    'address' => [
        'building' => '707, Ganesh Glory',
        'landmark' => 'Near BSNL Office',
        'road' => 'Off SG Highway',
        'area' => 'Jagatpur',
        'city' => 'Ahmedabad',
        'state' => 'Gujarat',
        'pincode' => '382470',
        'country' => 'India',
        'full' => '707, Ganesh Glory, Near BSNL Office, Off SG Highway, Jagatpur, Ahmedabad, Gujarat 382470, India',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3669.7562725514753!2d72.53696807589083!3d23.09706381390494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e8339b4b003a5%3A0xc3cfd6199a0d8e27!2sGanesh%20Glory!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin',
        'directions_url' => 'https://maps.google.com/?q=Ganesh+Glory+Off+SG+Highway+Jagatpur+Ahmedabad+382470',
    ],

    'working_hours' => [
        'days' => 'Monday – Saturday',
        'time' => '9:00 AM – 6:30 PM',
        'closed' => 'Sunday: Closed',
    ],

    'social' => [
        'linkedin' => 'https://www.linkedin.com/company/jeevit-international',
        'facebook' => 'https://www.facebook.com/jeevitinternational',
        'twitter' => 'https://twitter.com/jeevitintl',
    ],

    /*
    |--------------------------------------------------------------------------
    | Logistics Services Catalog
    |--------------------------------------------------------------------------
    | Centralized service repository for easy modification and expansion.
    */
    'services' => [
        'air-freight' => [
            'slug' => 'air-freight',
            'title' => 'Air Freight',
            'badge' => 'Fast & Time-Critical',
            'short_description' => 'Fast, scheduled, and charter air cargo solutions tailored for time-sensitive international shipments.',
            'hero_title' => 'Global Air Freight Solutions for Time-Sensitive Cargo',
            'overview' => 'When speed, reliability, and security are critical, Jeevit International provides comprehensive air cargo forwarding services. We coordinate with premier global air carriers to connect your consignments between leading international airports and commercial hubs.',
            'icon' => 'plane',
            'image' => 'https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Scheduled air cargo departures to major global hubs',
                'Express airport-to-airport and door-to-airport options',
                'Careful handling of high-value and perishable goods',
                'Comprehensive air waybill and export documentation support',
            ],
            'capabilities' => [
                'Direct Airline Space Bookings',
                'Oversized & Dangerous Goods Handling',
                'Pre-flight Security Screening Coordination',
                'Real-Time Milestone Tracking',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Booking & Planning', 'desc' => 'Assessment of cargo dimensions, schedule requirements, and optimal flight routings.'],
                ['step' => '02', 'title' => 'Documentation & Customs', 'desc' => 'Preparation of Air Waybill (AWB), export declarations, and regulatory clearances.'],
                ['step' => '03', 'title' => 'Air Transit', 'desc' => 'Priority airport ground handling, aircraft loading, and scheduled flight transit.'],
                ['step' => '04', 'title' => 'Arrival & Delivery', 'desc' => 'Destination de-consolidation, customs clearance assistance, and final handoff.'],
            ],
            'why_us' => 'Jeevit International balances speed and commercial viability, giving your urgent shipments priority attention without unnecessary overhead.',
        ],

        'ocean-freight' => [
            'slug' => 'ocean-freight',
            'title' => 'Ocean Freight',
            'badge' => 'Cost-Efficient & High Volume',
            'short_description' => 'Cost-effective Full Container Load (FCL) and Less than Container Load (LCL) solutions across global sea routes.',
            'hero_title' => 'Comprehensive Ocean Freight Services for Global Commerce',
            'overview' => 'Ocean freight forms the backbone of worldwide trade. Jeevit International offers robust sea cargo solutions connecting India’s primary seaports—including Mundra, Kandla, Nhava Sheva, and Hazira—with maritime destinations across North America, Europe, Africa, Asia, and the Middle East.',
            'icon' => 'ship',
            'image' => 'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Full Container Load (FCL) shipping with leading ocean liners',
                'Less than Container Load (LCL) consolidation services',
                'Port-to-port and integrated multimodal intermodal transport',
                'Specialized container types: High Cube, Flat Rack, and Open Top',
            ],
            'capabilities' => [
                'Carrier Space Allocation & Booking',
                'Container Stuffing, Lashing & Chocking Inspection',
                'Bill of Lading (B/L) Management',
                'Transshipment Coordination & Monitoring',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Route & Vessel Selection', 'desc' => 'Selecting the most efficient maritime lane and liner service for your volume.'],
                ['step' => '02', 'title' => 'Container Stuffing & Port Ingate', 'desc' => 'Container placement at factory or CFS, stuffing, sealing, and port movement.'],
                ['step' => '03', 'title' => 'Vessel Voyage', 'desc' => 'Deep-sea transit with periodic milestone updates and container tracking.'],
                ['step' => '04', 'title' => 'Port Discharge & Clearance', 'desc' => 'Offloading at destination port, ocean document surrender, and cargo handover.'],
            ],
            'why_us' => 'Extensive knowledge of Western India ports combined with strong maritime carrier relationships ensures consistent container availability and reliable transit times.',
        ],

        'road-transportation' => [
            'slug' => 'road-transportation',
            'title' => 'Road Transportation',
            'badge' => 'Pan-India Domestic Haulage',
            'short_description' => 'Dependable domestic surface transport and inland haulage connecting industrial zones, ICDs, and ports.',
            'hero_title' => 'Reliable Road Freight & Inland Container Haulage',
            'overview' => 'Surface transport is vital for bridging factories, warehouses, inland container depots (ICDs), and ports. Jeevit International provides organized road haulage solutions for full truckload (FTL), trailer container movement, and partial cargo movements across India.',
            'icon' => 'truck',
            'image' => '/images/truck1.jpeg',
            'features' => [
                'Full Truckload (FTL) and multi-axle trailer transport',
                'Inland container movement between ports and industrial inland ICDs',
                'Vetted transport fleet with experienced professional drivers',
                'Scheduled dispatch and nationwide route coordination',
            ],
            'capabilities' => [
                'Dedicated Container Trailers (20ft / 40ft)',
                'E-Way Bill Generation & In-Transit Compliance',
                'Route Risk & Clearance Assessments',
                'Factory-to-Port Direct Feeder Movements',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Vehicle Placement', 'desc' => 'Timely truck or trailer arrival at the designated loading dock or warehouse.'],
                ['step' => '02', 'title' => 'Cargo Inspection & Securing', 'desc' => 'Supervised loading, weight check, and weatherproof tarping/locking.'],
                ['step' => '03', 'title' => 'Highway Transit', 'desc' => 'Disciplined driving routes, toll point management, and active transit monitoring.'],
                ['step' => '04', 'title' => 'Safe Unloading & POD', 'desc' => 'On-site arrival, cargo condition verification, and signed Proof of Delivery.'],
            ],
            'why_us' => 'Strategic Gujarat location near SG Highway provides swift logistical access to Gujarat’s manufacturing belts and major Western coastal maritime corridors.',
        ],

        'custom-clearance' => [
            'slug' => 'custom-clearance',
            'title' => 'Custom Clearance',
            'badge' => 'Regulatory & Port Compliant',
            'short_description' => 'Expert customs brokerage ensuring thorough compliance, tariff classification, and smooth cargo release.',
            'hero_title' => 'Hassle-Free Customs Brokerage & Regulatory Compliance',
            'overview' => 'Navigating Indian customs regulations, export-import policies, and tariffs requires meticulous attention to detail. Jeevit International provides professional customs clearance coordination at air cargo complexes, seaports, and Inland Container Depots (ICDs) across India.',
            'icon' => 'file-check',
            'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Accurate HS code classification and duty calculation',
                'Preparation and filing of Shipping Bills and Bills of Entry',
                'Liaison with customs authorities, port authorities, and allied agencies',
                'Assistance with regulatory documentation, phytosanitary, and partner government agencies',
            ],
            'capabilities' => [
                'Electronic Data Interchange (EDI) Filing',
                'Duty Drawback & Export Incentive Coordination',
                'Bonded & Warehouse Clearance',
                'Customs Inspection Supervision',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Document Scrutiny', 'desc' => 'Verification of Commercial Invoice, Packing List, Certificate of Origin, and licences.'],
                ['step' => '02', 'title' => 'Customs EDI Filing', 'desc' => 'Prompt electronic transmission of Bill of Entry or Shipping Bill on ICEGATE.'],
                ['step' => '03', 'title' => 'Assessment & Examination', 'desc' => 'Coordination of customs appraisal, physical examination if flagged, and duty payment.'],
                ['step' => '04', 'title' => 'Out of Charge (OOC)', 'desc' => 'Receipt of final customs clearance order and gate pass generation for cargo release.'],
            ],
            'why_us' => 'We stay continuously updated on DGFT notices, Customs circulars, and bilateral trade agreements to prevent costly demurrage and detention charges.',
        ],

        'freight-forwarding' => [
            'slug' => 'freight-forwarding',
            'title' => 'Freight Forwarding',
            'badge' => 'End-to-End International Freight',
            'short_description' => 'End-to-end multimodal forwarding coordinating carrier booking, route planning, and cargo handover.',
            'hero_title' => 'Integrated Global Freight Forwarding Services',
            'overview' => 'As an international freight forwarder, Jeevit International orchestrates every phase of your supply chain journey. We combine air, ocean, and surface modes to craft integrated transportation paths tailored to your commercial schedules and cost requirements.',
            'icon' => 'globe',
            'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Multimodal transport combining air, sea, and land networks',
                'Comprehensive freight contract negotiation and space allocation',
                'Consolidated shipment handling and deconsolidation management',
                'Single-point-of-contact logistics coordination for shippers and consignees',
            ],
            'capabilities' => [
                'Incoterms Guidance (FOB, CIF, DAP, DDP, EXW)',
                'Cargo Insurance Coordination Support',
                'Multi-Country Transit Routing',
                'Dedicated Operational Key Account Management',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Freight Assessment', 'desc' => 'Review of commercial terms, cargo specifications, and timeline requirements.'],
                ['step' => '02', 'title' => 'Carrier Contract & Booking', 'desc' => 'Securing competitive freight space and optimal shipping schedules.'],
                ['step' => '03', 'title' => 'Multimodal Coordination', 'desc' => 'Managing seamless handover between trucking, port, and international carriers.'],
                ['step' => '04', 'title' => 'Delivery Confirmation', 'desc' => 'Final cargo delivery with complete documentation closure.'],
            ],
            'why_us' => 'Decades of combined logistics insight paired with customer-first personal attention gives you clear oversight over complex global freight lanes.',
        ],

        'warehousing' => [
            'slug' => 'warehousing',
            'title' => 'Warehousing & Distribution',
            'badge' => 'Secure Storage & Fulfilment',
            'short_description' => 'Secure warehousing, inventory management, cross-docking, and distribution coordination.',
            'hero_title' => 'Secure Warehousing, Storage & Distribution Solutions',
            'overview' => 'Effective warehousing provides crucial breathing room in international supply chains. Jeevit International coordinates storage, consolidation, and distribution solutions designed to keep your cargo secure and ready for swift onward dispatch.',
            'icon' => 'warehouse',
            'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Strategic warehousing facilities near major industrial belts and transport hubs',
                'Short-term staging and long-term cargo storage options',
                'Cargo palletization, shrink-wrapping, and export packaging',
                'Consolidation and cross-docking for high-throughput cargo',
            ],
            'capabilities' => [
                'Controlled Inventory Logging',
                'Material Handling Equipment Operations',
                'Customs Bonded Warehouse Liaison',
                'Pick, Pack & Order Dispatch',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Receiving & Inbound Check', 'desc' => 'Inspection of incoming goods against manifests and condition verification.'],
                ['step' => '02', 'title' => 'Storage & Tagging', 'desc' => 'Systematic placement, batch identification, and secure warehousing.'],
                ['step' => '03', 'title' => 'Value-Added Services', 'desc' => 'Repackaging, labeling, palletizing, or kitting as required by customer order.'],
                ['step' => '04', 'title' => 'Outbound Dispatch', 'desc' => 'Loading onto designated transport vehicles for timely distribution.'],
            ],
            'why_us' => 'Modern facility safety, clean storage conditions, and meticulous physical count procedures safeguard your commercial assets.',
        ],

        'project-cargo' => [
            'slug' => 'project-cargo',
            'title' => 'Project Cargo',
            'badge' => 'Heavy Lift & Breakbulk',
            'short_description' => 'Tailored logistics for heavy-lift, oversized equipment, plant machinery, and complex infrastructure shipments.',
            'hero_title' => 'Specialized Heavy Lift & Project Cargo Engineering',
            'overview' => 'Moving oversized, super-heavy, or non-standard industrial machinery requires specialized engineering and meticulous logistics planning. Jeevit International oversees project cargo movements with careful route surveys and dedicated equipment.',
            'icon' => 'box',
            'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Breakbulk and Heavy-Lift sea freight coordination',
                'Specialized hydraulic axles and low-bed trailer transport',
                'Physical route surveys, bridge load assessments, and clearance permits',
                'Rigging, crane placement, and technical lashing supervision',
            ],
            'capabilities' => [
                'Over-Dimensional Cargo (ODC) Movement',
                'Turnkey Industrial Plant Relocations',
                'Civil Authority Approvals & Escort Support',
                'Port Side Heavy Gear Stevedoring Liaison',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Technical Route Feasibility', 'desc' => 'Site assessment, overhead obstruction analysis, and turn radius validation.'],
                ['step' => '02', 'title' => 'Specialized Gear Mobilization', 'desc' => 'Securing multi-axle trailers, pullers, cranes, and lashing certified hardware.'],
                ['step' => '03', 'title' => 'Controlled Movement', 'desc' => 'Escorted slow-speed transit with daily route checkpoints and safety oversight.'],
                ['step' => '04', 'title' => 'Site Positioning & Offload', 'desc' => 'Careful placement on foundation or staging area at client project facility.'],
            ],
            'why_us' => 'Zero-compromise safety protocols and detailed project contingency plans protect multi-million dollar industrial machinery throughout transit.',
        ],

        'import-export-logistics' => [
            'slug' => 'import-export-logistics',
            'title' => 'Import & Export Logistics',
            'badge' => 'Cross-Border Trade Solutions',
            'short_description' => 'Comprehensive international trade logistics facilitating export shipments and smooth import arrivals.',
            'hero_title' => 'Streamlined Import & Export Trade Logistics Services',
            'overview' => 'International trade requires seamless coordination across banks, customs, ports, shipping lines, and inland handlers. Jeevit International provides complete import-export support to make cross-border transactions smooth and compliant.',
            'icon' => 'arrow-left-right',
            'image' => 'https://images.unsplash.com/photo-1574096079513-d8259312b785?auto=format&fit=crop&w=1200&q=80',
            'features' => [
                'Full lifecycle export dispatch and foreign port import coordination',
                'Foreign trade policy guidance and export incentive advisory',
                'Letter of Credit (LC) and commercial shipping document alignment',
                'Cross-border freight coordination for diverse merchandise lines',
            ],
            'capabilities' => [
                'Trade Documentation Accuracy Audits',
                'Certificate of Origin & Chamber Attestations',
                'Port Authority & Terminal Handling Clearances',
                'Comprehensive Cargo Marine Transit Advisory',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Commercial Alignment', 'desc' => 'Aligning shipping schedules with proforma invoices, LCs, and buyer deadlines.'],
                ['step' => '02', 'title' => 'Origin Execution', 'desc' => 'Pickup, customs clearing, port loading, and bill of lading release.'],
                ['step' => '03', 'title' => 'Ocean / Air Voyage', 'desc' => 'International transit monitoring and pre-arrival document dispatch.'],
                ['step' => '04', 'title' => 'Destination Delivery', 'desc' => 'Import customs coordination and final delivery to overseas customer.'],
            ],
            'why_us' => 'We treat your export and import shipments with the care of an internal logistics department, providing proactive communication at every milestone.',
        ],

        'temperature-controlled-logistics' => [
            'slug' => 'temperature-controlled-logistics',
            'title' => 'Temperature-Controlled Logistics',
            'badge' => 'Cold Chain & Integrity',
            'short_description' => 'Reefer container solutions and cold-chain coordination for pharmaceuticals, food, and perishable cargo.',
            'hero_title' => 'Cold Chain & Temperature-Controlled Freight Services',
            'overview' => 'Perishable goods and temperature-sensitive chemicals demand strict thermal consistency. Jeevit International coordinates refrigerated container (reefer) movements across sea, air, and road lanes with precise temperature parameter management.',
            'icon' => 'thermometer-snowflake',
            'image' => '/images/truck2.jpeg',
            'features' => [
                '20ft and 40ft High Cube refrigerated container bookings',
                'Strict pre-trip inspection (PTI) and container pre-cooling oversight',
                'Temperature monitoring and data-logger coordination',
                'Expedited transit priority to preserve sensitive product shelf life',
            ],
            'capabilities' => [
                'Chilled, Frozen, and Deep-Freeze Temperature Bands',
                'Genset-Powered Road Trailer Movements',
                'Reefer Plug-in Monitoring at Port & CFS Yards',
                'Cold-Chain Compliance Documentation',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Thermal Specification', 'desc' => 'Determining required setpoint, ventilation settings, and humidity ranges.'],
                ['step' => '02', 'title' => 'PTI & Equipment Release', 'desc' => 'Pre-trip container inspection ensuring functional refrigeration machinery.'],
                ['step' => '03', 'title' => 'Rapid Loading & Sealing', 'desc' => 'Quick loading to minimize ambient exposure and immediate power connection.'],
                ['step' => '04', 'title' => 'Monitored Transit & POD', 'desc' => 'Plug-in monitoring at transit points and handover with temperature audit log.'],
            ],
            'why_us' => 'Reliable cold-chain equipment coordination ensures your perishables and sensitive pharmaceuticals arrive in peak condition.',
        ],

        'door-to-door-logistics' => [
            'slug' => 'door-to-door-logistics',
            'title' => 'Door-to-Door Logistics',
            'badge' => 'Turnkey Single-Source Delivery',
            'short_description' => 'Turnkey logistics handling pickup from shipper premises to final destination delivery anywhere in the world.',
            'hero_title' => 'Turnkey End-to-End Door-to-Door Logistics Solutions',
            'overview' => 'Simplify your logistics operations by letting Jeevit International manage the complete transport sequence. From factory floor pickup to final receiver premises, we assume responsibility for each leg of the journey.',
            'icon' => 'package-check',
            'image' => '/images/door-to-door.jpeg',
            'features' => [
                'Single contract and unified logistics accountability from start to finish',
                'Pickup from supplier manufacturing unit or warehouse',
                'Origin and destination customs brokerage included',
                'Direct delivery to final consignee unloading facility',
            ],
            'capabilities' => [
                'EXW (Ex Works) & DDP (Delivered Duty Paid) Coordination',
                'Unified Milestone Tracking & Reporting',
                'No Multiple Handover Hassles for Shippers',
                'Dedicated Customer Service Manager',
            ],
            'process' => [
                ['step' => '01', 'title' => 'Origin Pickup', 'desc' => 'Truck dispatch to manufacturer dock and preliminary cargo receipt.'],
                ['step' => '02', 'title' => 'Export Processing', 'desc' => 'Inland transit, terminal handling, and origin customs processing.'],
                ['step' => '03', 'title' => 'Main International Leg', 'desc' => 'Air or ocean freight transit with proactive tracking milestones.'],
                ['step' => '04', 'title' => 'Destination Delivery', 'desc' => 'Import release, last-mile surface delivery, and final recipient signoff.'],
            ],
            'why_us' => 'Eliminate the friction of managing separate truckers, customs brokers, and forwarders with one transparent, accountable partner.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Industries We Serve
    |--------------------------------------------------------------------------
    | Realistic sectors where logistics capabilities apply.
    */
    'industries' => [
        [
            'slug' => 'pharmaceuticals',
            'title' => 'Pharmaceuticals & Healthcare',
            'short' => 'Temperature-controlled, secure transit for medicines, active ingredients, and health supplies.',
            'icon' => 'heart-pulse',
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80',
            'points' => ['Cold-chain integrity', 'Time-sensitive customs clearance', 'Sanitary cargo handling', 'Documentation precision'],
        ],
        [
            'slug' => 'automotive',
            'title' => 'Automotive & Components',
            'short' => 'Just-in-time delivery for auto parts, assemblies, accessories, and replacement components.',
            'icon' => 'car',
            'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=800&q=80',
            'points' => ['Scheduled transit routes', 'Containerized component safety', 'Multi-tier supplier coordination', 'Pan-India inland movement'],
        ],
        [
            'slug' => 'engineering',
            'title' => 'Engineering & Machinery',
            'short' => 'Tailored freight for precision tools, industrial equipment, components, and fabricated goods.',
            'icon' => 'cog',
            'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
            'points' => ['Heavy-lift handling', 'Custom crating advisory', 'Port handling coordination', 'Breakbulk transport capability'],
        ],
        [
            'slug' => 'chemicals',
            'title' => 'Chemicals & Allied Products',
            'short' => 'Compliant transportation for non-hazardous and specialty chemical consignments.',
            'icon' => 'flask',
            'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80',
            'points' => ['Regulatory safety documentation', 'Leak-proof container stuffing', 'Material Safety Data Sheet (MSDS) adherence', 'Port clearance vigilance'],
        ],
        [
            'slug' => 'textiles',
            'title' => 'Textiles & Garments',
            'short' => 'Efficient export logistics for Gujarat and India’s thriving textile, yarn, and fabric producers.',
            'icon' => 'scissors',
            'image' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=800&q=80',
            'points' => ['High-volume containerization', 'Clean, moisture-controlled storage', 'Seasonal shipment spikes support', 'Export documentation efficiency'],
        ],
        [
            'slug' => 'consumer-goods',
            'title' => 'Consumer Goods & FMCG',
            'short' => 'Scalable distribution and warehousing for retail goods, electronics, and household products.',
            'icon' => 'shopping-bag',
            'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
            'points' => ['Inland distribution networks', 'High-throughput cross docking', 'Batch tracking transparency', 'Reliable retail delivery windows'],
        ],
        [
            'slug' => 'food-perishables',
            'title' => 'Food & Perishables',
            'short' => 'Specialized refrigerated shipping for agricultural commodities, spices, and processed food.',
            'icon' => 'utensils',
            'image' => 'https://images.unsplash.com/photo-1615811361523-6bd03d7748e7?auto=format&fit=crop&w=800&q=80',
            'points' => ['Reefer container precision', 'Phytosanitary inspection support', 'Priority port gate-in', 'Moisture and odor isolation'],
        ],
        [
            'slug' => 'industrial-equipment',
            'title' => 'Industrial Equipment & Heavy Hardware',
            'short' => 'Specialized logistics for infrastructure projects, electrical transformers, and raw steel items.',
            'icon' => 'shield-check',
            'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80',
            'points' => ['Flat rack & open top containers', 'Turnkey transport oversight', 'Hydraulic trailer haulage', 'Route feasibility assistance'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Strategic Maritime Gateways & Cargo Corridors
    |--------------------------------------------------------------------------
    */
    'gateways' => [
        [
            'name' => 'Mundra Port Maritime Gateway',
            'state' => 'Gulf of Kutch, Gujarat',
            'type' => 'Deep-Sea Container Terminal',
            'image' => 'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=1000&q=80',
            'desc' => 'India’s premier commercial deep-draft port offering direct vessel sailings to Europe, North America, Africa, and the Far East with expedited CFS ingate and vessel turnaround.',
            'highlights' => ['Direct Vessel Sailings to US & Europe', 'Large-Scale CFS Staging Grounds', 'Swift Electronic Gate Clearances', 'Fast Highway & Rail Corridor to Ahmedabad'],
        ],
        [
            'name' => 'Nhava Sheva (JNPT) & Pipavav',
            'state' => 'West Coast Container Gateways',
            'type' => 'Premier Maritime Container Terminals',
            'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1000&q=80',
            'desc' => 'Key maritime gateways on the Arabian Sea connecting peninsular industrial centers to global ocean carrier alliances with high-frequency sailings.',
            'highlights' => ['Multi-Terminal Berth Operations', 'Hazardous & ISO Tank Container Facilities', 'Extensive Global Carrier Lineups', 'Continuous Vessel Tracking Coordination'],
        ],
        [
            'name' => 'Ahmedabad & Mumbai Air Cargo Hubs',
            'state' => 'AMD & BOM International Freight Terminals',
            'type' => 'Air Freight & Charter Gateways',
            'image' => 'https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=1000&q=80',
            'desc' => 'Dedicated air freight coordination featuring certified pharmaceutical cold-rooms, priority pallet screening, and scheduled international cargo flights.',
            'highlights' => ['Temperature-Controlled Cold Chain Storage', 'Round-the-Clock Customs Appraisal & AWB', 'Direct Commercial Belly & Freighter Allocations', 'Express Time-Critical Urgent Consignments'],
        ],
        [
            'name' => 'Inland Container Depots (ICD Sabarmati & Sanand)',
            'state' => 'Ahmedabad Industrial Cluster, Gujarat',
            'type' => 'Dry Port & Inland Terminal Infrastructure',
            'image' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1000&q=80',
            'desc' => 'Inland dry ports enabling factory-side container stuffing, customs examination, and sealed rail movement directly to maritime berths without port congestion.',
            'highlights' => ['Factory-Side Container Placement', 'On-Site ICEGATE Customs Appraisal & OOC', 'Direct Rail Linkages to Western Ports', 'Drastically Reduces Port Demurrage Risks'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Core Values
    |--------------------------------------------------------------------------
    */
    'core_values' => [
        [
            'title' => 'Integrity',
            'desc' => 'We operate with absolute transparency in all freight pricing, schedules, and cargo handling practices.',
            'icon' => 'shield',
        ],
        [
            'title' => 'Reliability',
            'desc' => 'Dependable schedules and proactive communication ensure your supply chain operates without unexpected surprises.',
            'icon' => 'clock',
        ],
        [
            'title' => 'Customer Commitment',
            'desc' => 'Every shipment is treated with personal attention, crafting bespoke solutions for unique business needs.',
            'icon' => 'users',
        ],
        [
            'title' => 'Operational Efficiency',
            'desc' => 'Optimized multimodal routings and swift document turnaround save valuable time and reduce demurrage risks.',
            'icon' => 'zap',
        ],
        [
            'title' => 'Transparency',
            'desc' => 'Clear status milestones, straightforward tariffs, and direct access to responsible logistics personnel.',
            'icon' => 'eye',
        ],
        [
            'title' => 'Continuous Improvement',
            'desc' => 'Constantly refining processes, carrier partnerships, and logistics tech to serve your cargo better.',
            'icon' => 'trending-up',
        ],
    ],
];
