<?php
if (!defined('ABSPATH')) exit;

function smartsite_service_data() {
    return array(
      'it-infrastructure'=>array(
        'number'=>'01 / INFRASTRUCTURE','title'=>'IT Infrastructure','subtitle'=>'Reliable technology foundations for your organisation.',
        'intro'=>'Build a dependable IT environment with servers, networks, devices and systems that are secure, documented and ready to grow.',
        'description'=>'Your IT infrastructure should support your people and business goals — not slow them down. SmartSite helps plan, deploy and maintain practical infrastructure for small and medium businesses, schools and organisations. We focus on reliability, clear documentation, sensible security and solutions that can be supported over time.',
        'audience'=>array('Small and medium businesses that need dependable day-to-day IT','Schools and organisations managing devices, users and shared systems','Teams modernising ageing servers, networks or virtual environments'),
        'problems'=>array('Unreliable servers, network interruptions or slow systems','No clear inventory of devices, software or user accounts','Unplanned downtime and uncertainty about recovery','Growing infrastructure with no consistent documentation'),
        'services'=>array('Windows Server and Linux administration','Active Directory, identity and access management','Network design, VLANs, DNS, DHCP and Wi-Fi','Proxmox VE, VMware ESXi and Hyper-V virtualisation','Device deployment, imaging and asset management','Monitoring, maintenance and technical support'),
        'technologies'=>array('Windows Server','Linux','Active Directory','Proxmox VE','VMware ESXi','Hyper-V','Wazuh','Terraform'),
        'faq'=>array(
          array('Can you support an existing IT environment?','Yes. We can review your current setup, document key components and agree a practical support or improvement plan.'),
          array('Do you work with both Windows and Linux servers?','Yes. We work with Windows Server and common Linux server platforms, depending on your requirements.'),
          array('Can you help with virtualisation?','Yes. We can help plan and configure Proxmox VE, VMware ESXi and Microsoft Hyper-V environments.'),
          array('Do you provide ongoing maintenance?','Maintenance can be scoped around updates, monitoring, backups, documentation and agreed support tasks.')
        ),
        'related'=>array('server-cloud','containers-virtualisation','security-connectivity')
      ),
      'open-source-solutions'=>array(
        'number'=>'02 / BUSINESS SYSTEMS','title'=>'Open Source Solutions','subtitle'=>'Flexible business systems without unnecessary complexity.',
        'intro'=>'Use proven open-source platforms to manage assets, support users, organise projects and improve everyday workflows.',
        'description'=>'Open-source software can give organisations flexibility, control and room to adapt. SmartSite helps select, deploy and customise platforms around your real processes. We take care of installation, configuration, access controls, backups, updates and handover documentation.',
        'audience'=>array('Schools and businesses tracking computers and equipment','IT teams that need a helpdesk and structured support requests','Organisations coordinating projects, documents and internal workflows'),
        'problems'=>array('Assets and licences tracked in spreadsheets','Support requests arriving through disconnected channels','Projects with unclear ownership, deadlines or progress','Business information spread across too many tools'),
        'services'=>array('GLPI IT asset management, inventory and helpdesk','Snipe-IT equipment and licence tracking','OpenProject task and project management','CRM and ERP platform implementation support','Document management and workflow automation','Updates, backups, security and ongoing administration'),
        'technologies'=>array('GLPI','Snipe-IT','OpenProject','Nextcloud','Docker','MariaDB','Linux','REST APIs'),
        'faq'=>array(
          array('What does open source mean for my business?','It means the software source code is available under an open-source licence. Costs and obligations vary by product, hosting and support requirements.'),
          array('Can you migrate data from spreadsheets?','Often yes. We first review the structure and quality of the data, then plan a safe import and validation process.'),
          array('Can you customise GLPI?','We can configure GLPI entities, fields, workflows and supported plugins, and assess custom development where needed.'),
          array('Do you provide hosting and backups?','Yes. Hosting, backup and maintenance can be included in the implementation scope or arranged separately.')
        ),
        'related'=>array('it-infrastructure','server-cloud','website-development')
      ),
      'server-cloud'=>array(
        'number'=>'03 / HOSTING','title'=>'Server & Cloud','subtitle'=>'Stable Linux servers, cloud hosting and carefully planned migrations.',
        'intro'=>'Run your websites and business applications on a secure, maintainable server platform with backups and monitoring.',
        'description'=>'Whether you need a new VPS, a hosting control panel or a migration from an existing provider, SmartSite can help plan and configure the environment. We pay attention to security updates, DNS, SSL, mail authentication, backups and recovery procedures.',
        'audience'=>array('Businesses hosting WordPress sites or business applications','Organisations moving from shared hosting or an ageing server','Teams that need a managed Linux VPS and clearer backup processes'),
        'problems'=>array('Websites hosted on an undocumented or outdated server','Unclear backup coverage and no tested recovery process','DNS, SSL or business email authentication problems','A migration that needs to minimise service disruption'),
        'services'=>array('Linux VPS setup and administration','CyberPanel and web hosting configuration','Website, database and application migrations','DNS, SSL, SPF, DKIM and DMARC configuration','Backup planning and recovery testing','Server hardening, monitoring and maintenance'),
        'technologies'=>array('Linux','CyberPanel','OpenLiteSpeed','Nginx','Apache','MariaDB','SSL / TLS','Bash'),
        'faq'=>array(
          array('Can you migrate my existing website?','Yes. We can assess the current hosting, plan files and database migration, test the result and coordinate the DNS change.'),
          array('Will you configure SSL certificates?','We can configure and verify SSL/TLS certificates and automatic renewal where supported by the hosting platform.'),
          array('Are backups included?','Backup frequency, retention and off-site storage are agreed for each project. We recommend testing restoration, not just creating backups.'),
          array('Can you manage my VPS after setup?','Ongoing administration can include updates, monitoring, security checks and agreed maintenance tasks.')
        ),
        'related'=>array('security-connectivity','website-development','containers-virtualisation')
      ),
      'containers-virtualisation'=>array(
        'number'=>'04 / PLATFORM','title'=>'Containers & Virtualisation','subtitle'=>'Make better use of your infrastructure with containers and virtual machines.',
        'intro'=>'Deploy applications in repeatable environments and manage virtual machines with a clear approach to storage, networking and recovery.',
        'description'=>'Containers and virtualisation make it easier to separate workloads, test changes and use hardware efficiently. SmartSite helps design environments that are understandable and maintainable, from a single Docker Compose stack to a virtualisation host.',
        'audience'=>array('Businesses running several applications on one or more servers','Developers and IT teams needing repeatable test environments','Organisations consolidating hardware or modernising virtual machines'),
        'problems'=>array('Applications installed manually with inconsistent settings','Services competing for resources on one server','Virtual machines without a documented backup plan','Difficult deployments and upgrades between environments'),
        'services'=>array('Docker and Docker Compose deployments','Portainer setup and container management','Proxmox VE host and virtual machine configuration','VMware ESXi and Microsoft Hyper-V environments','Container networking and persistent storage','Backup, updates and operational documentation'),
        'technologies'=>array('Docker','Docker Compose','Portainer','Proxmox VE','VMware','Hyper-V','Linux','Traefik'),
        'faq'=>array(
          array('When should I use containers instead of virtual machines?','Containers are useful for packaging applications and dependencies. Virtual machines provide a separate operating-system environment. The right choice depends on isolation, compatibility and operations.'),
          array('Can you deploy an existing Docker Compose project?','Yes. We can review the compose files, environment variables, volumes, networking and backup needs before deployment.'),
          array('Can containers use persistent data?','Yes. Persistent volumes and a suitable backup strategy are essential for databases and other stateful services.'),
          array('Do you support Proxmox?','We can help configure Proxmox hosts, storage, networking and virtual machines, subject to the hardware and project scope.')
        ),
        'related'=>array('server-cloud','it-infrastructure','security-connectivity')
      ),
      'website-development'=>array(
        'number'=>'05 / DIGITAL','title'=>'Website Development','subtitle'=>'Professional WordPress websites that are easy to manage.',
        'intro'=>'Create a clear online presence with responsive WordPress design, useful content, practical integrations and ongoing care.',
        'description'=>'A good business website should explain what you do, make it easy to get in touch and work well on mobile devices. SmartSite builds and improves WordPress websites with attention to structure, performance, accessibility and maintainability.',
        'audience'=>array('Small businesses creating or refreshing their website','Organisations that need a manageable WordPress content platform','Businesses needing technical maintenance or custom integrations'),
        'problems'=>array('An outdated website that does not represent the business','Pages that are difficult to edit or do not work well on mobile','Slow loading, plugin conflicts or neglected updates','A need to connect forms, email or business tools'),
        'services'=>array('WordPress website design and development','Elementor page building and reusable layouts','Custom plugin development and API integrations','Website maintenance, updates and backups','Technical SEO, accessibility and performance improvements','Hosting, SSL and business email setup'),
        'technologies'=>array('WordPress','Elementor','PHP','HTML / CSS','JavaScript','REST API','Rank Math','Fluent Forms'),
        'faq'=>array(
          array('Will I be able to edit the website myself?','Yes. We can build editable pages with WordPress and Elementor and provide a handover so you can update text and images.'),
          array('Can you improve an existing WordPress website?','Yes. We can review the theme, plugins, performance and content structure before recommending changes.'),
          array('Do you provide website hosting?','Hosting can be provided as part of a project or coordinated with your existing hosting provider.'),
          array('Can you build custom WordPress functionality?','We can assess requirements for custom plugins, integrations and API-based workflows.')
        ),
        'related'=>array('server-cloud','open-source-solutions','security-connectivity')
      ),
      'security-connectivity'=>array(
        'number'=>'06 / SECURITY','title'=>'Security & Connectivity','subtitle'=>'Secure connections and practical protection for people and systems.',
        'intro'=>'Connect remote users and locations safely, improve visibility and reduce avoidable security risks.',
        'description'=>'Security is not one product or one setting. It is a combination of sensible network design, secure access, updates, monitoring, email protection and documented recovery. SmartSite helps implement controls that fit the size and needs of your organisation.',
        'audience'=>array('Businesses with staff working remotely or across locations','Organisations that need secure access to internal systems','Teams improving firewall, email and server security practices'),
        'problems'=>array('Remote access exposed without clear access controls','Flat networks with limited separation between devices','Email messages failing authentication or landing in spam','Limited visibility of suspicious activity and system health'),
        'services'=>array('WireGuard, OpenVPN and Tailscale VPN','Firewall configuration and network segmentation','Secure remote access and site-to-site connectivity','SPF, DKIM and DMARC email authentication','Server and endpoint monitoring','Security reviews, hardening and documentation'),
        'technologies'=>array('WireGuard','OpenVPN','Tailscale','OPNsense','FortiGate','Wazuh','SPF / DKIM / DMARC','TLS'),
        'faq'=>array(
          array('Can you set up secure remote access?','We can assess your network and configure an appropriate VPN or remote-access solution with access limited to the systems users need.'),
          array('What are SPF, DKIM and DMARC?','They are email-domain authentication mechanisms that help receiving mail systems verify authorised sending and detect spoofing.'),
          array('Can you segment my network?','Yes. Network segmentation can separate groups of devices and restrict unnecessary traffic, depending on your firewall and switching equipment.'),
          array('Do you provide security monitoring?','We can deploy and configure monitoring tools and agree what events, alerts and maintenance actions are in scope.')
        ),
        'related'=>array('it-infrastructure','server-cloud','containers-virtualisation')
      )
    );
}

function smartsite_svg_illustration($slug) {
    $common = 'fill="none" stroke="#48c9e7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"';
    $drawings = array(
      'it-infrastructure'=>'<rect x="40" y="28" width="112" height="34" rx="7"/><rect x="40" y="75" width="112" height="34" rx="7"/><rect x="40" y="122" width="112" height="34" rx="7"/><circle cx="58" cy="45" r="4" fill="#48c9e7"/><circle cx="58" cy="92" r="4" fill="#48c9e7"/><circle cx="58" cy="139" r="4" fill="#48c9e7"/><path d="M75 45h58M75 92h58M75 139h58"/>',
      'open-source-solutions'=>'<rect x="38" y="32" width="116" height="110" rx="12"/><path d="M38 65h116M77 32v110M115 32v110M38 101h116"/><circle cx="58" cy="49" r="4" fill="#48c9e7"/><path d="M91 83h12m-6-6v12M129 119h12"/>',
      'server-cloud'=>'<path d="M59 119H47a22 22 0 0 1 1-44 36 36 0 0 1 68-9 28 28 0 0 1 7 55H59Z"/><path d="M78 132h52M91 145h26M104 116V91m-12 12 12-12 12 12"/>',
      'containers-virtualisation'=>'<path d="m96 24 62 35v72l-62 35-62-35V59l62-35Z"/><path d="m34 59 62 36 62-36M96 95v71M65 42l62 36M127 42 65 78"/><rect x="79" y="83" width="34" height="25" rx="4"/>',
      'website-development'=>'<rect x="30" y="32" width="132" height="100" rx="10"/><path d="M30 57h132M48 45h2m12 0h2m12 0h2"/><path d="m76 83-13 12 13 12m40-24 13 12-13 12m-12-20-12 32"/><path d="M65 148h62"/>',
      'security-connectivity'=>'<path d="M96 23 148 43v40c0 37-22 60-52 78-30-18-52-41-52-78V43l52-20Z"/><path d="m73 94 16 16 32-36"/><circle cx="96" cy="88" r="31" opacity=".35"/>'
    );
    $inner = isset($drawings[$slug]) ? $drawings[$slug] : $drawings['it-infrastructure'];
    return '<svg class="ss-illustration" viewBox="0 0 192 192" role="img" aria-label="'.esc_attr__('Service illustration','smartsite').'" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="ssg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#153d5b"/><stop offset="1" stop-color="#0b1b2c"/></linearGradient></defs><rect x="4" y="4" width="184" height="184" rx="28" fill="url(#ssg)" stroke="#234862"/> <g '.$common.'>'.$inner.'</g></svg>';
}

function smartsite_technology_mark($technology) {
    $key = strtolower($technology);
    $svg = '';
    if (strpos($key, 'linux') !== false) {
        // Simple locally-rendered penguin mark, inspired by the Linux mascot.
        $svg = '<path d="M16 6c-5 0-8 4-8 9v4c-3 2-4 5-3 8l4 3 3-3h10l3 3 4-3c1-3 0-6-3-8v-4c0-5-3-9-10-9Z" fill="#f2f5f8"/><ellipse cx="16" cy="17" rx="4" ry="6" fill="#26384b"/><path d="m12 13-4-2m12 2 4-2" stroke="#26384b" stroke-width="2"/><path d="m13 20 3 2 3-2-3-2Z" fill="#f5b335"/><path d="m12 28-3 3m10-3 3 3" stroke="#f5b335" stroke-width="2.5" stroke-linecap="round"/>';
    } elseif (strpos($key, 'proxmox') !== false) {
        $svg = '<path d="M5 6h8l7 10-7 10H5l7-10L5 6Z" fill="#e65b32"/><path d="M19 6h8l-7 10 7 10h-8l-7-10 7-10Z" fill="#f28b32"/>';
    } elseif (strpos($key, 'hyper-v') !== false || strpos($key, 'hyper v') !== false) {
        $svg = '<path d="M4 5h11v11H4zM17 5h11v11H17zM4 18h11v11H4zM17 18h11v11H17z" fill="#35a8e8"/><path d="M15 10h2v8h-2z" fill="#b7e7ff"/>';
    } elseif (strpos($key, 'windows') !== false) {
        $svg = '<path d="M3 6 14 4v11H3V6Zm13-2 12-2v13H16V4ZM3 17h11v11L3 26V17Zm13 0h12v13l-12-2V17Z" fill="#31a8e0"/>';
    } elseif (strpos($key, 'vmware') !== false) {
        $svg = '<path d="M3 10c4-7 9 7 13 0s9 7 13 0" stroke="#35a9e0" stroke-width="4" fill="none" stroke-linecap="round"/><path d="M3 21c4-7 9 7 13 0s9 7 13 0" stroke="#e7f3fa" stroke-width="3" fill="none" stroke-linecap="round"/>';
    } elseif (strpos($key, 'docker') !== false) {
        $svg = '<path d="M4 17h23c-1 7-6 10-13 10-5 0-9-3-10-10Z" fill="#2496ed"/><path d="M7 12h4v4H7zm5 0h4v4h-4zm5 0h4v4h-4zm-5-5h4v4h-4zm5 0h4v4h-4z" fill="#2496ed"/><path d="M24 13c3-2 5-1 6 1-2 2-4 2-6 1" fill="#2496ed"/>';
    } elseif (strpos($key, 'wordpress') !== false) {
        $svg = '<circle cx="16" cy="16" r="13" fill="none" stroke="#e9f4fb" stroke-width="2.5"/><path d="m8 10 5 14 4-10 4 10 5-14" fill="none" stroke="#35a8e0" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>';
    } elseif (strpos($key, 'wireguard') !== false) {
        $svg = '<path d="M16 3 28 10v12l-12 7L4 22V10L16 3Z" fill="none" stroke="#e9f4fb" stroke-width="2.5"/><path d="M10 16h12m-6-6v12" stroke="#55c8e6" stroke-width="2.5"/>';
    } elseif (strpos($key, 'terraform') !== false) {
        $svg = '<path d="M4 5 14 11v11L4 16V5Zm12 6 10 6v11l-10-6V11Z" fill="#8b6ce8"/><path d="M16 0 26 6v9l-10-6V0Z" fill="#b19af5"/>';
    } elseif (strpos($key, 'glpi') !== false) {
        $svg = '<circle cx="16" cy="16" r="12" fill="none" stroke="#55c8e6" stroke-width="3"/><path d="M21 12a7 7 0 1 0 1 8h-6v-4h10v3" stroke="#eaf6fc" stroke-width="2.5" fill="none" stroke-linecap="round"/>';
    } elseif (strpos($key, 'wazuh') !== false) {
        $svg = '<path d="M4 8 16 3l12 5-4 16-8 5-8-5L4 8Z" fill="none" stroke="#55c8e6" stroke-width="2.5"/><path d="m9 16 4 4 8-9" stroke="#eaf6fc" stroke-width="2.5" fill="none" stroke-linecap="round"/>';
    } elseif (strpos($key, 'openproject') !== false) {
        $svg = '<circle cx="16" cy="16" r="12" fill="none" stroke="#55c8e6" stroke-width="3"/><path d="M16 9a7 7 0 1 1-6 10" stroke="#eaf6fc" stroke-width="3" fill="none" stroke-linecap="round"/>';
    } else {
        $initial = strtoupper(substr(preg_replace('/[^a-z0-9]/i','',$technology),0,1));
        $svg = '<rect x="4" y="4" width="24" height="24" rx="6" fill="#173c58" stroke="#55c8e6"/><text x="16" y="22" text-anchor="middle" font-size="16" font-weight="700" fill="#55c8e6">'.esc_html($initial).'</text>';
    }
    return '<svg class="ss-tech-logo" viewBox="0 0 32 32" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">'.$svg.'</svg>';
}

function smartsite_render_faq($faqs) {
    if (empty($faqs)) return;
    echo '<section class="ss-section ss-faq"><div class="ss-container ss-faq-wrap"><div><span class="ss-kicker">COMMON QUESTIONS</span><h2>Frequently asked questions</h2><p class="ss-body">A few answers to help you understand what is involved. If your question is not covered, get in touch.</p></div><div class="ss-faq-list">';
    foreach ($faqs as $i=>$faq) {
        echo '<details class="ss-faq-item"'.($i===0?' open':'').'><summary>'.esc_html($faq[0]).'<span>+</span></summary><div><p>'.esc_html($faq[1]).'</p></div></details>';
    }
    echo '</div></div></section>';
}

function smartsite_render_service($data, $slug) {
    ?>
    <section class="ss-page-hero ss-service-hero"><div class="ss-container ss-service-hero-grid">
      <div><span class="ss-eyebrow"><?php echo esc_html($data['number']); ?></span><h1><?php echo esc_html($data['title']); ?></h1><p class="ss-lead"><?php echo esc_html($data['intro']); ?></p><div class="ss-actions"><a class="ss-button ss-button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Discuss your project ↗</a><a class="ss-text-link" href="#ss-service-details">Explore what we do ↓</a></div></div>
      <div class="ss-service-art"><?php echo smartsite_svg_illustration($slug); ?><span class="ss-art-caption">SMARTSITE / CONNECTED IT</span></div>
    </div></section>
    <section class="ss-section" id="ss-service-details"><div class="ss-container ss-content-grid"><div><span class="ss-kicker">A PRACTICAL APPROACH</span><h2>Technology that works for your organisation.</h2><p class="ss-body"><?php echo esc_html($data['description']); ?></p></div><div class="ss-panel"><span class="ss-kicker">HOW WE CAN HELP</span><ul class="ss-feature-list"><?php foreach($data['services'] as $item): ?><li><span class="ss-check">✓</span><?php echo esc_html($item); ?></li><?php endforeach; ?></ul></div></div></section>
    <section class="ss-section ss-alt"><div class="ss-container ss-two-cards"><div><span class="ss-kicker">WHO IT'S FOR</span><h2>Support shaped around your needs.</h2><ul class="ss-feature-list"><?php foreach($data['audience'] as $item): ?><li><span class="ss-check">↗</span><?php echo esc_html($item); ?></li><?php endforeach; ?></ul></div><div><span class="ss-kicker">COMMON CHALLENGES</span><h2>Problems we help you solve.</h2><ul class="ss-feature-list"><?php foreach($data['problems'] as $item): ?><li><span class="ss-check">✓</span><?php echo esc_html($item); ?></li><?php endforeach; ?></ul></div></div></section>
    <section class="ss-section"><div class="ss-container"><div class="ss-section-heading"><div><span class="ss-kicker">TOOLS & PLATFORMS</span><h2>Technologies we work with.</h2></div><p>Technology choices depend on your requirements, existing environment and support needs.</p></div><div class="ss-tech-list"><?php foreach($data['technologies'] as $tech): ?><span class="ss-tech-badge"><?php echo smartsite_technology_mark($tech); ?><b><?php echo esc_html($tech); ?></b></span><?php endforeach; ?></div></div></section>
    <section class="ss-section ss-process"><div class="ss-container"><span class="ss-kicker">HOW WE WORK</span><h2>Clear steps. No unnecessary complexity.</h2><div class="ss-process-grid"><div><b>01</b><h3>Understand</h3><p>We discuss your goals, current setup and constraints.</p></div><div><b>02</b><h3>Plan</h3><p>We define a practical scope, priorities and next steps.</p></div><div><b>03</b><h3>Implement</h3><p>We configure, test and document the agreed solution.</p></div><div><b>04</b><h3>Support</h3><p>We can help maintain and improve the environment.</p></div></div></div></section>
    <?php smartsite_render_faq($data['faq']); ?>
    <section class="ss-section ss-related"><div class="ss-container"><span class="ss-kicker">RELATED SERVICES</span><h2>Explore other SmartSite services.</h2><div class="ss-related-grid">
    <?php $all=smartsite_service_data(); foreach($data['related'] as $rel): if(empty($all[$rel])) continue; ?>
      <a class="ss-related-card" href="<?php echo esc_url(home_url('/'.$rel.'/')); ?>"><span><?php echo esc_html($all[$rel]['number']); ?></span><b><?php echo esc_html($all[$rel]['title']); ?> ↗</b><small><?php echo esc_html($all[$rel]['subtitle']); ?></small></a>
    <?php endforeach; ?>
    </div></div></section>
    <section class="ss-cta"><div class="ss-container ss-cta-inner"><div><span class="ss-kicker">HAVE A PROJECT IN MIND?</span><h2>Let's talk about <?php echo esc_html(strtolower($data['title'])); ?>.</h2><p>Tell us what you need and we’ll help you identify a practical next step.</p></div><a class="ss-button ss-button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact SmartSite ↗</a></div></section>
    <?php
}

function smartsite_render_default_home() {
    ?>
    <section class="ss-home-hero"><div class="ss-container ss-hero-grid"><div class="ss-hero-copy">
      <span class="ss-eyebrow"><i></i> IT INFRASTRUCTURE · OPEN SOURCE · DIGITAL SOLUTIONS</span>
      <h1>Technology that <em>moves your business</em> forward.</h1>
      <p>From servers and secure networks to business systems and modern websites — SmartSite helps you build, manage and grow with confidence.</p>
      <div class="ss-actions"><a class="ss-button ss-button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Discuss your project ↗</a><a class="ss-button ss-button-outline" href="#ss-services">Explore our services ↓</a></div>
      <div class="ss-stats">
        <div class="ss-stat-item">
          <span class="ss-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 12h8M8 17h5"/><circle cx="17" cy="17" r=".8"/></svg></span>
          <strong>IT</strong><span>Infrastructure</span>
        </div>
        <div class="ss-stat-item">
          <span class="ss-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m8 5-6 7 6 7M16 5l6 7-6 7M14 3l-4 18"/></svg></span>
          <strong>Open</strong><span>Source systems</span>
        </div>
        <div class="ss-stat-item">
          <span class="ss-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 2 1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2Z"/><path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/></svg></span>
          <strong>AI</strong><span>Automation</span>
        </div>
      </div>
    </div><div class="ss-orbit" aria-label="SmartSite connected technology services">
      <div class="ss-orbit-glow"></div>
      <div class="ss-orbit-ring ring-one"></div><div class="ss-orbit-ring ring-two"></div>
      <span class="ss-orbit-node node-one"></span><span class="ss-orbit-node node-two"></span><span class="ss-orbit-node node-three"></span>
      <div class="ss-orbit-core"><img class="ss-core-logo" src="<?php echo esc_url(SMARTSITE_URI . '/assets/img/smartsite-s.png'); ?>" width="64" height="74" alt="SmartSite" decoding="async"><b>SMARTSITE</b><small>CONNECTED IT</small></div>
      <div class="ss-float-card card-top"><span>▤</span><div><b>Server & Cloud</b><small>Infrastructure</small></div><i></i></div>
      <div class="ss-float-card card-left"><span>⌘</span><div><b>Open Source</b><small>Business systems</small></div><i></i></div>
      <div class="ss-float-card card-bottom"><span>◇</span><div><b>Secure Networks</b><small>VPN & security</small></div><i></i></div>
      <div class="ss-float-card card-extra card-tl"><span>◎</span><div><b>Websites & Stores</b><small>WordPress sites</small></div><i></i></div>
      <div class="ss-float-card card-extra card-mr"><span>✦</span><div><b>AI Automation</b><small>Smarter workflows</small></div><i></i></div>
      <div class="ss-float-card card-extra card-bl"><span>⬢</span><div><b>Managed Hosting</b><small>Care plans</small></div><i></i></div>
      <div class="ss-orbit-caption">Practical technology. Built around your needs.</div>
    </div></div>
    <div class="ss-container ss-home-techline">
      <span class="ss-techline-heading">POWERED BY OPEN TECHNOLOGIES</span>
      <div class="ss-techline-logos">
        <?php foreach (array('Linux','Proxmox','Docker','WordPress','Windows Server') as $tech): ?>
          <span class="ss-techline-badge"><?php echo smartsite_technology_mark($tech); ?><b><?php echo esc_html($tech); ?></b></span>
        <?php endforeach; ?>
      </div>
    </div></section>
    <section class="ss-section ss-services" id="ss-services"><div class="ss-container"><div class="ss-section-heading"><div><span class="ss-kicker">WHAT WE DO</span><h2>Technology built around your business.</h2></div><p>Practical IT services, open-source platforms and digital solutions — brought together under one roof.</p></div><div class="ss-service-grid">
    <?php $cards=smartsite_service_data(); foreach($cards as $slug=>$card): ?><a class="ss-service-card" href="<?php echo esc_url(home_url('/'.$slug.'/')); ?>"><span class="ss-card-number"><?php echo esc_html($card['number']); ?></span><?php echo smartsite_svg_illustration($slug); ?><h3><?php echo esc_html($card['title']); ?></h3><p><?php echo esc_html($card['subtitle']); ?></p><b>Explore service ↗</b></a><?php endforeach; ?>
    </div></div></section>
    <section class="ss-section ss-process"><div class="ss-container">
      <div class="ss-process-heading"><span class="ss-kicker">OUR PROCESS</span><h2>Turning ideas into reliable IT solutions.</h2><p>From the first conversation to ongoing support, every step is clear, practical and focused on your goals.</p></div>
      <div class="ss-process-grid ss-process-five">
        <article class="ss-process-step"><div class="ss-process-icon"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 24c0-8 7-15 16-15s16 7 16 15-7 15-16 15H13l-5 3v-9a15 15 0 0 1 0-9Z"/><path d="M16 24h.1M24 24h.1M32 24h.1"/></svg></div><b>01</b><h3>Discovery</h3><p>We learn about your goals, current systems and the challenges you want to solve.</p></article>
        <article class="ss-process-step"><div class="ss-process-icon"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M12 7h17l8 8v26H12zM29 7v9h8M18 24h13M18 30h13M18 36h8"/></svg></div><b>02</b><h3>Planning</h3><p>We recommend a suitable approach, define the scope and agree priorities.</p></article>
        <article class="ss-process-step"><div class="ss-process-icon"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="6" y="8" width="36" height="29" rx="4"/><path d="M6 16h36M13 12h.1M18 12h.1M18 25l-5 4 5 4M30 25l5 4-5 4M26 23l-4 12"/></svg></div><b>03</b><h3>Implementation</h3><p>We build, configure or migrate the agreed solution using proven tools.</p></article>
        <article class="ss-process-step"><div class="ss-process-icon"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="21" cy="21" r="13"/><path d="m31 31 10 10M15 21l4 4 8-9"/></svg></div><b>04</b><h3>Testing</h3><p>We check functionality, security and reliability, then document the result.</p></article>
        <article class="ss-process-step"><div class="ss-process-icon"><svg viewBox="0 0 48 48" aria-hidden="true"><path d="M7 31 29 9l10 10-22 22H7zM25 13l10 10M7 41l10-10M31 7l4-4 10 10-4 4"/></svg></div><b>05</b><h3>Launch & Support</h3><p>We hand over the solution and can help maintain and improve it over time.</p></article>
      </div>
    </div></section>
    <?php smartsite_render_faq(array(
        array('What kind of IT services does SmartSite provide?','SmartSite works across IT infrastructure, Linux and Windows servers, virtualisation, networking, open-source business systems, WordPress websites, security and automation. We can help with a focused project or ongoing technical support.'),
        array('Can you work with our existing systems?','Yes. We start by understanding your current environment and requirements. Where practical, we improve or integrate with what you already use rather than replacing systems unnecessarily.'),
        array('Do you support open-source platforms?','Yes. We can help deploy, configure and maintain platforms such as GLPI, Proxmox VE, Docker-based services and other open-source solutions. The right option depends on your needs.'),
        array('Do you provide remote support across Ireland?','Remote work can be arranged across Ireland. On-site support may be available by arrangement, depending on the location and project.'),
        array('How much does an IT project cost?','Costs depend on the scope, complexity and ongoing support required. Contact us with a short description of your project and we can discuss the next step.'),
        array('Can you maintain a solution after installation?','Yes. Support and maintenance can be discussed as part of the project, including updates, monitoring, backups and improvements where agreed.')
      )); ?>
    <section class="ss-home-faq-contact"><div class="ss-container ss-home-faq-contact-inner"><div><h3>Still have a question?</h3><p>Tell us what you are trying to achieve. We will help you identify a practical next step.</p></div><a class="ss-button ss-button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact SmartSite ↗</a></div></section>
    <section class="ss-home-contact-form"><div class="ss-container ss-home-contact-form-inner"><div class="ss-home-contact-form-heading"><span class="ss-kicker">GET IN TOUCH</span><h2>Tell us about your project.</h2><p>Send us a few details and we’ll get back to you to discuss the next step.</p></div><div class="ss-fluent-form-wrap"><?php if (shortcode_exists('fluentform')) { echo do_shortcode('[fluentform id="1"]'); } elseif (current_user_can('manage_options')) { echo '<p class="ss-form-notice">Activate Fluent Forms and create or check form ID 1 to display the contact form here.</p>'; } ?></div></div></section>
    <section class="ss-cta"><div class="ss-container ss-cta-inner"><div><span class="ss-kicker">HAVE A PROJECT IN MIND?</span><h2>Let’s make your IT work smarter.</h2><p>Tell us what you’re looking to achieve and we’ll help you plan the next step.</p></div><a class="ss-button ss-button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Talk to our team ↗</a></div></section>
    <?php
}
