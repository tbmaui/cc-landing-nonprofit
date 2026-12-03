import { createFileRoute } from "@tanstack/react-router";
import {
  ArrowRight, BookOpen, Building2, Check, Cloud, FileBarChart, HandCoins, HeartHandshake, Landmark,
  LineChart, Plus, Scale, ShieldCheck, Sprout, UserCheck, Wallet, ClipboardCheck, Users, RefreshCcw, Target,
} from "lucide-react";
import hero from "@/assets/nonprofit-hero.jpg";
import { Button } from "@/components/ui/button";

const QUOTE_URL = "https://www.completecontroller.com/pricing-sign-up/";
const HOA_URL = "https://www.completecontroller.com/info/hoa-bookkeeping-services/";
const TITLE = "Nonprofit & Government Accounting Services";
const DESC =
  "Complete Controller offers nonprofit and government accounting services to strengthen financial transparency, fund management, oversight, and accountability.";

const nonprofitList = [
  "Contribution and donation tracking", "Restricted and unrestricted resource accounting", "Grant expenditure tracking",
  "Program and functional expense classification", "Budget-to-actual reporting", "Cash flow monitoring",
  "Board-level financial reporting", "Audit and Form 990 preparation support", "Outsourced controller services",
];
const governmentList = [
  "Financial transaction recording and classification", "Account reconciliations", "Public funding and expenditure tracking",
  "Fund accounting support", "Budget monitoring and variance reporting", "Grant-related financial recordkeeping",
  "Vendor payment and expense tracking", "Financial reporting for leadership and governing bodies",
  "Accounting process and internal control support", "Audit readiness and supporting documentation",
];
const solutions = [
  { icon: BookOpen, t: "Professional Bookkeeping", c: "Build a dependable financial foundation with accurate transaction recording, account reconciliations, expense classification, and organized financial records." },
  { icon: Scale, t: "Fund Accounting Support", c: "Maintain visibility into financial resources according to their designated purposes, restrictions, or fund classifications. Understand how resources are allocated and used within your organization's applicable accounting framework." },
  { icon: HandCoins, t: "Grant Accounting Support", c: "Track grant-related financial activity, expenditures, funding balances, and supporting documentation to assist with financial oversight and grant reporting responsibilities." },
  { icon: LineChart, t: "Budget Monitoring & Financial Planning", c: "Compare actual financial activity with approved budgets, identify spending variances, and recognize potential funding challenges before they disrupt operations." },
  { icon: FileBarChart, t: "Financial Reporting", c: "Provide executive leadership, board members, finance committees, and governing bodies with meaningful financial information that supports transparency, oversight, and informed decision-making." },
  { icon: Wallet, t: "Cash Flow Management", c: "Understand available operating resources, funding cycles, reimbursement timing, and upcoming financial commitments to support operational continuity." },
  { icon: ShieldCheck, t: "Internal Controls & Financial Oversight", c: "Strengthen accounting processes, establish clearer financial responsibilities, and identify opportunities to improve oversight and accountability." },
  { icon: ClipboardCheck, t: "Audit & Financial Review Readiness", c: "Maintain organized accounting records, reconciled accounts, and supporting documentation to assist independent auditors, tax professionals, and financial reviewers." },
  { icon: UserCheck, t: "Outsourced Controller Services", c: "Access experienced financial oversight, accounting process reviews, financial analysis, and reporting guidance without necessarily building a full internal accounting department." },
];
const visibility = [
  "Available operating resources", "Restricted and designated funding", "Outstanding financial commitments",
  "Program and project expenditures", "Budget performance and spending variances", "Upcoming funding and reimbursement cycles",
  "Long-term financial obligations",
];
const npOrgs = [
  "Charitable organizations", "Foundations", "Community development organizations", "Educational and youth programs",
  "Faith-based organizations", "Animal welfare organizations", "Arts and cultural organizations",
  "Membership and professional associations", "Advocacy organizations", "Health and human service organizations",
];
const govOrgs = [
  "Government entities", "Public service organizations", "Government administrative operations",
  "Publicly funded programs", "Community development initiatives",
];
const reasons = [
  { icon: Users, t: "Real People. Dedicated Expertise.", c: "Work with professional accounting teams who take the time to understand your organization's financial structure, operational challenges, and goals." },
  { icon: Target, t: "Industry-Informed Accounting", c: "Benefit from our experience supporting organizations with complex funding structures, financial oversight responsibilities, and specialized reporting needs." },
  { icon: FileBarChart, t: "Greater Financial Transparency", c: "Gain meaningful visibility into funding activity, operating expenses, financial commitments, and organizational performance through dependable accounting records and reporting." },
  { icon: HeartHandshake, t: "Flexible Financial Support", c: "Whether you work with a volunteer treasurer, an internal bookkeeper, a finance director, or an established accounting department, our services can complement your existing resources." },
  { icon: Cloud, t: "Cloud-Based Accounting Technology", c: "Collaborate with your accounting team through cloud-based technology that supports accessibility, organized financial information, and efficient accounting processes." },
  { icon: RefreshCcw, t: "Support That Evolves With You", c: "As your funding sources, programs, reporting responsibilities, and operational needs change, your accounting support should evolve alongside them." },
];
const testimonials = [
  { quote: "The onboarding went awesome… I really like working with my Complete Controller team.", name: "Libbey Sanford", org: "Austin Recovery" },
  { quote: "My Complete Controller bookkeeper is wonderful, quick to respond… and has made this process really smooth.", name: "Lydia Carroll", org: "TX FCCLA" },
];
const steps = [
  { t: "Tell Us About Your Organization", c: "We begin by understanding your mission, funding structure, financial responsibilities, accounting challenges, and existing processes." },
  { t: "Find the Right Accounting Solution", c: "Together, we identify the bookkeeping and controller services that align with your organization's needs, internal resources, and reporting responsibilities." },
  { t: "Build Dependable Financial Processes", c: "Your accounting team works with you to organize financial information, establish consistent accounting processes, and support meaningful reporting." },
  { t: "Move Forward With Confidence", c: "With dependable financial information and ongoing accounting support, your leadership team can focus on making informed decisions and fulfilling its responsibilities." },
];
const faqs = [
  { q: "What are nonprofit accounting services?", a: "Nonprofit accounting services include bookkeeping, contribution tracking, fund accounting support, expense classification, account reconciliation, financial reporting, and financial oversight. These services help organizations manage resources responsibly and maintain transparency with leadership, donors, and funding partners." },
  { q: "How is nonprofit accounting different from traditional business accounting?", a: "Nonprofit accounting emphasizes financial accountability, donor restrictions, program expenditures, and resource stewardship rather than generating profits for owners. Financial reporting helps leadership understand how resources are received, allocated, and used to fulfill the organization's mission." },
  { q: "What are government accounting services?", a: "Government accounting services support the recording, tracking, management, and reporting of public financial resources. Services may include fund accounting, expenditure tracking, budget monitoring, account reconciliations, and financial reporting based on applicable accounting and reporting requirements." },
  { q: "Does Complete Controller provide accounting services for government entities?", a: "Yes. Complete Controller provides outsourced bookkeeping and financial oversight for government entities. Services are structured around each organization's accounting requirements, reporting responsibilities, existing financial resources, and operational needs." },
  { q: "How is government accounting different from nonprofit accounting?", a: "Government accounting focuses on public resource management, budgetary accountability, and applicable governmental reporting requirements. Nonprofit accounting focuses on mission-related financial activity, contributions, donor restrictions, and program expenditures. Each operates under distinct accounting frameworks and reporting responsibilities." },
  { q: "Can nonprofit and government organizations outsource their accounting?", a: "Yes. Organizations can outsource bookkeeping, financial reporting support, and controller services while retaining appropriate internal oversight. Outsourced accounting can complement existing financial teams and provide additional expertise without necessarily expanding internal staffing." },
  { q: "What is fund accounting?", a: "Fund accounting is an approach that tracks financial resources according to their designated purposes, restrictions, or fund classifications. Nonprofit and government organizations apply fund accounting practices differently based on their applicable accounting frameworks and reporting requirements." },
  { q: "What is the difference between restricted and unrestricted nonprofit funds?", a: "Restricted funds are resources subject to donor-imposed limitations on their use or timing. Unrestricted funds are resources without donor-imposed restrictions, although they may still be subject to organizational commitments or other requirements. Tracking these resources appropriately helps leadership understand what funding is available for specific purposes." },
  { q: "Can Complete Controller help with grant accounting?", a: "Yes. Complete Controller can support grant accounting through organized financial records, grant expenditure tracking, funding balance monitoring, and supporting documentation. Specific grant accounting and reporting responsibilities are determined by the organization's funding requirements and service agreement." },
  { q: "What financial reports should nonprofit boards review?", a: "Nonprofit boards should regularly review the statement of financial position, statement of activities, budget-to-actual reports, cash flow information, and relevant restricted resource balances. Additional program and functional expense reports can support informed financial oversight." },
  { q: "How can government entities improve financial accountability?", a: "Government entities can strengthen financial accountability through consistent account reconciliations, organized supporting documentation, budget monitoring, appropriate financial controls, and timely reporting. Clear accounting processes help leadership understand how public resources are allocated and used." },
  { q: "When should an organization consider outsourced controller services?", a: "Organizations may benefit from controller services when funding structures become more complex, reporting requirements increase, internal controls need improvement, or leadership requires additional financial oversight. Outsourced controller services can complement existing accounting staff and administrative teams." },
  { q: "Can Complete Controller help our organization prepare for an audit?", a: "Yes. Complete Controller supports audit readiness by maintaining organized accounting records, reconciling accounts, and preparing relevant supporting documentation. Independent auditors remain responsible for conducting audits and issuing audit opinions." },
  { q: "Does Complete Controller prepare Form 990?", a: "Complete Controller can support Form 990 preparation by maintaining organized accounting records and providing relevant financial information to your tax professional. Specific tax preparation responsibilities should be confirmed as part of your service agreement." },
  { q: "Can Complete Controller work with our existing accounting team or volunteer treasurer?", a: "Yes. Our services can complement internal bookkeepers, finance directors, administrative staff, volunteer treasurers, and other financial professionals. The level of support depends on your organization's existing resources and financial needs." },
  { q: "How much do outsourced nonprofit and government accounting services cost?", a: "Pricing depends on transaction volume, organizational complexity, funding structure, reporting requirements, and the level of bookkeeping or controller support needed. Complete Controller provides personalized quotes based on your organization's specific financial responsibilities." },
];

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: `${TITLE} | Complete Controller` },
      { name: "description", content: DESC },
      { property: "og:title", content: `${TITLE} | Complete Controller` },
      { property: "og:description", content: DESC },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
    scripts: [{
      type: "application/ld+json",
      children: JSON.stringify({
        "@context": "https://schema.org", "@type": "FAQPage",
        mainEntity: faqs.map((f) => ({ "@type": "Question", name: f.q, acceptedAnswer: { "@type": "Answer", text: f.a } })),
      }),
    }],
  }),
  component: NonprofitPage,
});

function CtaButton({ label, href = QUOTE_URL }: { label: string; href?: string }) {
  return (
    <Button variant="conversion" asChild>
      <a href={href}>{label} <ArrowRight className="h-4 w-4" aria-hidden="true" /></a>
    </Button>
  );
}

function CheckList({ items, inverse = false }: { items: string[]; inverse?: boolean }) {
  return (
    <ul className="text-body grid gap-x-6 sm:grid-cols-2">
      {items.map((e) => (
        <li key={e} className={`flex items-start gap-3 border-b py-3 ${inverse ? "border-brand-soft/30" : ""}`}>
          <Check className={`mt-1.5 h-3.5 w-3.5 shrink-0 ${inverse ? "text-accent" : "text-primary"}`} />{e}
        </li>
      ))}
    </ul>
  );
}

function NonprofitPage() {
  return (
    <main>
      <header className="sticky top-0 z-20 border-b bg-background">
        <div className="container-cc flex h-16 items-center justify-between">
          <a href="https://www.completecontroller.com" className="font-display text-lg text-foreground">Complete Controller</a>
          <div className="hidden sm:block"><CtaButton label="Get a Free Quote" /></div>
        </div>
      </header>

      {/* 01 Hero */}
      <section className="relative flex min-h-[clamp(520px,72vh,720px)] items-center overflow-hidden bg-brand-dark">
        <img src={hero} alt="Nonprofit finance director reviewing records with volunteers" width={1920} height={1088} className="absolute inset-0 h-full w-full object-cover sm:translate-x-[14%] sm:scale-[1.4]" />
        <div className="absolute inset-0 bg-hero-overlay" />
        <div className="container-cc relative z-10 py-12 text-inverse sm:py-24">
          <p className="eyebrow mb-5 text-accent">Nonprofit & Government</p>
          <h1 className="text-h1 max-w-2xl">{TITLE}</h1>
          <p className="font-display mt-5 max-w-xl text-2xl leading-snug">
            Financial Clarity for Organizations That <em className="text-accent">Serve Others</em>
          </p>
          <p className="text-body mt-6 max-w-lg opacity-90">
            Every dollar has a purpose. Every financial decision has an impact. Complete Controller provides outsourced bookkeeping and controller services for nonprofit organizations and government entities. We help leadership teams manage resources responsibly, strengthen financial accountability, and make informed decisions that benefit the people and communities they serve.
          </p>
          <p className="text-body mt-4 font-semibold">Your commitment is to others. Our commitment is to you.</p>
          <div className="mt-8"><CtaButton label="Get Your Free Quote" /></div>
        </div>
      </section>

      {/* 02 Challenges */}
      <section className="section-pad">
        <div className="container-cc grid items-start gap-12 lg:grid-cols-[1.3fr_1fr] lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-primary">The responsibility</p>
            <h2 className="text-h2">Your Financial Responsibilities Go Beyond the Bottom Line</h2>
            <div className="text-body mt-6 space-y-4 text-muted-foreground">
              <p>Your mission drives your organization. Sound financial management helps sustain it.</p>
              <p>Managing restricted funds, complex budgets, reporting requirements, and stakeholder expectations requires more than traditional bookkeeping. It demands financial transparency, accurate reporting, and responsible stewardship of every dollar.</p>
              <p>Complete Controller combines professional bookkeeping, comprehensive financial reporting, and controller-level expertise to help your organization strengthen financial oversight, make informed decisions, and remain focused on its mission.</p>
              <p className="font-display text-xl text-foreground">Because the more clearly you understand your finances, the more effectively you can serve others.</p>
            </div>
          </div>
          <div className="space-y-4">
            <div className="rounded-md border-l-2 border-accent bg-muted p-7">
              <Sprout className="h-6 w-6 text-primary" />
              <h3 className="text-h3 mt-3">For nonprofit organizations</h3>
              <p className="text-body mt-2 text-muted-foreground">Success means advancing a mission, expanding programs, and making the most of every contribution.</p>
            </div>
            <div className="rounded-md border-l-2 border-primary bg-muted p-7">
              <Landmark className="h-6 w-6 text-primary" />
              <h3 className="text-h3 mt-3">For government entities</h3>
              <p className="text-body mt-2 text-muted-foreground">It means delivering essential services, managing public resources responsibly, and maintaining financial transparency.</p>
            </div>
          </div>
        </div>
      </section>

      {/* 03 Nonprofit */}
      <section className="section-pad bg-muted">
        <div className="container-cc grid gap-12 lg:grid-cols-2 lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-primary">Nonprofit expertise</p>
            <h2 className="text-h2">Specialized Accounting for Nonprofit Organizations</h2>
            <p className="font-display mt-4 text-xl text-primary">Protect your resources. Strengthen your mission. Expand your impact.</p>
            <div className="text-body mt-6 space-y-4 text-muted-foreground">
              <p>Nonprofit leaders must balance the needs of their communities with donor expectations, funding requirements, operating expenses, and long-term financial sustainability.</p>
              <p>A healthy bank balance doesn't necessarily mean funding is available for everyday operations. Donor restrictions, reimbursement-based grants, and upcoming program commitments can complicate even the most carefully planned budgets.</p>
              <p>Complete Controller helps nonprofit organizations maintain accurate financial records and gain meaningful visibility into their financial resources.</p>
            </div>
          </div>
          <div>
            <p className="eyebrow mb-3 text-muted-foreground">Our nonprofit accounting support includes</p>
            <CheckList items={nonprofitList} />
            <p className="text-body mt-6 text-muted-foreground">With dependable financial information, your leadership team can better understand program costs, anticipate financial challenges, and direct resources where they can make the greatest difference.</p>
            <div className="mt-8"><CtaButton label="Let's Talk About Your Nonprofit" /></div>
          </div>
        </div>
      </section>

      {/* 04 Government */}
      <section className="section-pad bg-brand-dark text-inverse">
        <div className="container-cc grid gap-12 lg:grid-cols-2 lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-accent">Government expertise</p>
            <h2 className="text-h2">Specialized Accounting for Government Entities</h2>
            <p className="font-display mt-4 text-xl text-accent">Responsible financial management. Transparent reporting. Stronger communities.</p>
            <div className="text-body mt-6 space-y-4 opacity-85">
              <p>Government entities are entrusted with managing public resources while balancing operational demands, approved budgets, reporting responsibilities, and community expectations.</p>
              <p>Reliable accounting processes are essential to understanding how public funds are received, allocated, and spent.</p>
              <p>Complete Controller provides outsourced bookkeeping and financial oversight that can complement existing government accounting teams and administrative operations.</p>
              <p>We recognize that government accounting requirements differ from those of nonprofit organizations and commercial businesses. Our services are structured around each organization's specific financial responsibilities, accounting framework, and operational needs.</p>
            </div>
          </div>
          <div>
            <p className="eyebrow mb-3 opacity-70">Our government accounting support may include</p>
            <CheckList items={governmentList} inverse />
            <p className="text-body mt-6 opacity-85">With organized financial records and meaningful reporting, leadership can make more informed decisions about the resources entrusted to them.</p>
            <div className="mt-8"><CtaButton label="Discuss Your Government Accounting Needs" /></div>
          </div>
        </div>
      </section>

      {/* 05 Solutions */}
      <section className="section-pad">
        <div className="container-cc">
          <div className="max-w-2xl">
            <p className="eyebrow mb-4 text-primary">Accounting solutions</p>
            <h2 className="text-h2">Financial Solutions Built Around Your Organization</h2>
            <p className="text-body mt-5 text-muted-foreground">No two organizations operate exactly alike. Your funding sources, reporting requirements, internal resources, and financial responsibilities determine the type of accounting support you need. Complete Controller offers flexible bookkeeping and controller services designed to complement your existing team.</p>
          </div>
          <div className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {solutions.map(({ icon: Icon, t, c }) => (
              <article key={t} className="rounded-md border bg-card p-7 shadow-card transition-transform duration-300 hover:-translate-y-1">
                <span className="inline-flex h-9 w-9 items-center justify-center rounded-sm bg-brand-tint text-primary"><Icon className="h-4 w-4" /></span>
                <h3 className="text-h3 mt-5">{t}</h3>
                <p className="text-body mt-2 text-muted-foreground">{c}</p>
              </article>
            ))}
          </div>
          <div className="mt-10"><CtaButton label="Find the Right Accounting Solution" /></div>
        </div>
      </section>

      {/* 06 Education */}
      <section className="section-pad bg-muted">
        <div className="container-cc grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-primary">Financial insight</p>
            <h2 className="text-h2">Know More Than What's in Your Bank Account</h2>
            <div className="text-body mt-6 space-y-4 text-muted-foreground">
              <p>Having money in the bank and having money available to spend are not always the same thing.</p>
              <p>A nonprofit may have received a significant donation restricted to a future program. A government entity may have funding designated for a specific public project.</p>
              <p>Without clear financial classifications and reporting, leadership may make decisions based on resources that aren't available for their intended use.</p>
            </div>
            <div className="mt-8 rounded-md border bg-card p-6 shadow-card">
              <div className="flex justify-between text-xs font-semibold uppercase tracking-wider text-muted-foreground"><span>Bank balance</span><span>What it can fund</span></div>
              <div className="mt-3 flex h-4 overflow-hidden rounded-sm">
                <div className="w-[45%] bg-primary" /><div className="w-[35%] bg-brand-soft" /><div className="w-[20%] bg-accent" />
              </div>
              <div className="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-muted-foreground">
                <span className="flex items-center gap-1.5"><i className="h-2 w-2 rounded-full bg-primary" />Available operating</span>
                <span className="flex items-center gap-1.5"><i className="h-2 w-2 rounded-full bg-brand-soft" />Restricted / designated</span>
                <span className="flex items-center gap-1.5"><i className="h-2 w-2 rounded-full bg-accent" />Committed</span>
              </div>
            </div>
          </div>
          <div>
            <p className="eyebrow mb-3 text-muted-foreground">Gain greater visibility into</p>
            <ul className="text-body">
              {visibility.map((v) => <li key={v} className="flex gap-3 border-b py-3"><Check className="mt-1.5 h-3.5 w-3.5 shrink-0 text-primary" />{v}</li>)}
            </ul>
            <p className="text-body mt-6 text-muted-foreground">Understanding these distinctions helps leadership make responsible decisions, protect financial resources, and maintain operational stability.</p>
            <p className="font-display mt-6 text-xl text-foreground">Because financial clarity isn't simply knowing how much money you have. It's understanding what that money can accomplish.</p>
          </div>
        </div>
      </section>

      {/* 07 Orgs served */}
      <section className="section-pad">
        <div className="container-cc">
          <div className="mx-auto max-w-2xl text-center">
            <p className="eyebrow mb-4 text-primary">Who we serve</p>
            <h2 className="text-h2">Supporting Organizations That Make a Difference</h2>
            <p className="text-body mt-5 text-muted-foreground">Complete Controller recognizes that mission-driven and public-serving organizations operate across a wide range of industries, funding structures, and financial environments.</p>
          </div>
          <div className="mt-12 grid gap-5 md:grid-cols-2">
            {[{ icon: HeartHandshake, t: "Nonprofit Organizations", items: npOrgs }, { icon: Building2, t: "Government & Public Sector", items: govOrgs }].map(({ icon: Icon, t, items }) => (
              <div key={t} className="rounded-md border bg-card p-8 shadow-card">
                <div className="flex items-center justify-between"><h3 className="font-display text-[1.75rem]">{t}</h3><Icon className="h-7 w-7 text-accent" /></div>
                <ul className="text-body mt-5 grid gap-x-6 sm:grid-cols-2">
                  {items.map((i) => <li key={i} className="flex gap-3 border-b py-2.5"><Check className="mt-1.5 h-3.5 w-3.5 shrink-0 text-primary" />{i}</li>)}
                </ul>
              </div>
            ))}
          </div>
          <p className="text-body mx-auto mt-10 max-w-2xl text-center text-muted-foreground">Whether your organization relies on donations, grants, public funding, membership dues, or program-generated revenue, dependable financial information is essential to fulfilling your responsibilities. Our accounting solutions are designed around your organization's needs, rather than a one-size-fits-all approach.</p>
        </div>
      </section>

      {/* 08 Broader experience */}
      <section className="section-pad bg-muted">
        <div className="container-cc grid items-center gap-12 lg:grid-cols-[1.3fr_1fr] lg:gap-20">
          <div>
            <p className="eyebrow mb-4 text-primary">Broader experience</p>
            <h2 className="text-h2">Experience Beyond Traditional Business Accounting</h2>
            <div className="text-body mt-6 space-y-4 text-muted-foreground">
              <p>Managing financial resources on behalf of others carries a distinct responsibility.</p>
              <p>Complete Controller's experience supporting nonprofit organizations, government entities, and homeowners associations provides a broader understanding of the financial stewardship, accountability, and reporting challenges these organizations face.</p>
              <p>While each sector has different accounting requirements, they share a need for dependable financial records, responsible resource management, transparent reporting, and informed leadership.</p>
              <p>Our experience across these sectors informs how we approach accounting support while respecting the unique financial structure of each organization.</p>
            </div>
          </div>
          <div className="rounded-md border-l-2 border-accent bg-card p-8 shadow-card">
            <p className="eyebrow text-accent">Community associations</p>
            <h3 className="text-h3 mt-3">Serving a homeowners or community association?</h3>
            <p className="text-body mt-4 text-muted-foreground">Complete Controller also provides specialized <a href={HOA_URL} className="text-primary underline underline-offset-2">HOA accounting services</a> designed around homeowner assessments, operating expenses, reserve funds, and community financial reporting.</p>
            <div className="mt-6"><CtaButton label="Explore Our HOA Accounting Services" href={HOA_URL} /></div>
          </div>
        </div>
      </section>

      {/* 09 Why */}
      <section className="section-pad">
        <div className="container-cc">
          <div className="max-w-2xl">
            <p className="eyebrow mb-4 text-primary">Why us</p>
            <h2 className="text-h2">Why Complete Controller?</h2>
            <p className="font-display mt-4 text-xl text-primary">Financial expertise grounded in real relationships.</p>
            <p className="text-body mt-5 text-muted-foreground">We believe accounting should do more than document what happened. It should help leadership understand what's happening now and prepare for what comes next.</p>
          </div>
          <div className="mt-12 grid gap-x-10 gap-y-12 border-t pt-10 md:grid-cols-2 lg:grid-cols-3">
            {reasons.map(({ icon: Icon, t, c }, i) => (
              <div key={t}>
                <div className="flex items-start justify-between gap-4">
                  <h3 className="font-display text-[1.5rem] leading-tight">{t}</h3>
                  <Icon aria-hidden="true" className="mt-1 h-7 w-7 shrink-0 text-accent" />
                </div>
                <p className="text-body mt-4 text-muted-foreground">{c}</p>
                <span aria-hidden="true" className="mt-6 block text-xs tabular-nums text-brand-soft">0{i + 1}</span>
              </div>
            ))}
          </div>
          <p className="text-body mt-12 max-w-2xl text-muted-foreground">At Complete Controller, we believe strong financial relationships are built on communication, accountability, expertise, and a shared commitment to your organization's success.</p>
        </div>
      </section>

      {/* 10 Testimonials */}
      <section className="section-pad bg-muted">
        <div className="container-cc">
          <div className="mx-auto max-w-xl text-center">
            <p className="eyebrow mb-4 text-primary">Client feedback</p>
            <h2 className="text-h2">Trusted by Organizations That Serve Others</h2>
            <p className="text-body mt-5 text-muted-foreground">Behind every successful organization is a team of people committed to making a difference. We're proud to support organizations that dedicate their resources, expertise, and energy to improving lives and strengthening communities.</p>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2">
            {testimonials.map((t) => (
              <figure key={t.name} className="rounded-md border bg-card p-8 shadow-card">
                <span aria-hidden="true" className="font-display block text-5xl leading-none text-accent">“</span>
                <blockquote className="font-display mt-3 text-xl leading-snug text-foreground">{t.quote}</blockquote>
                <figcaption className="mt-6 border-t pt-4">
                  <span className="block font-semibold">{t.name}</span>
                  <span className="text-body block text-muted-foreground">{t.org}</span>
                </figcaption>
              </figure>
            ))}
          </div>
        </div>
      </section>

      {/* 11 Getting started */}
      <section className="section-pad">
        <div className="container-cc">
          <p className="eyebrow mb-4 text-primary">Getting started</p>
          <h2 className="text-h2">Getting Started Is Simple</h2>
          <ol className="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            {steps.map((s, i) => (
              <li key={s.t} className="border-t-2 border-accent pt-6">
                <span className="font-display text-4xl text-primary">0{i + 1}</span>
                <h3 className="text-h3 mt-3">{s.t}</h3>
                <p className="text-body mt-2 text-muted-foreground">{s.c}</p>
              </li>
            ))}
          </ol>
          <div className="mt-12"><CtaButton label="Get Your Personalized Quote" /></div>
        </div>
      </section>

      {/* 12 FAQ */}
      <section className="section-pad bg-muted">
        <div className="container-narrow">
          <p className="eyebrow mb-4 text-center text-primary">FAQ</p>
          <h2 className="text-h2 text-center">Frequently Asked Questions</h2>
          <div className="mt-10 space-y-3">
            {faqs.map((f) => (
              <details key={f.q} className="group rounded-md border bg-card px-6 py-5">
                <summary className="flex cursor-pointer list-none items-start justify-between gap-6 font-display text-h3">
                  {f.q}
                  <Plus className="mt-1 h-5 w-5 shrink-0 text-accent transition-transform group-open:rotate-45" />
                </summary>
                <p className="text-body mt-3 text-muted-foreground">{f.a}</p>
              </details>
            ))}
          </div>
        </div>
      </section>

      {/* 13 Final CTA */}
      <section className="section-pad bg-primary text-center text-primary-foreground">
        <div className="container-narrow">
          <h2 className="text-h2">Stronger Financials. Greater Impact.</h2>
          <p className="text-body mx-auto mt-5 max-w-xl opacity-90">Your work makes a difference. Your financial foundation should help you make an even greater one. Whether you're advancing a nonprofit mission, expanding community programs, or managing public resources, Complete Controller is here to support your financial responsibilities.</p>
          <p className="text-body mx-auto mt-4 max-w-xl opacity-90">Together, we can build dependable accounting processes, strengthen financial transparency, and help your organization move forward with greater confidence.</p>
          <p className="font-display mx-auto mt-6 max-w-xl text-xl">You take care of the people who depend on you. Let us help take care of the numbers.</p>
          <div className="mt-10"><CtaButton label="Get Your Free Quote Today" /></div>
        </div>
      </section>

      <footer className="bg-brand-dark py-10 text-center text-xs text-inverse opacity-80">
        <p>Complete Controller | Real People. Real Expertise. Real Financial Clarity.</p>
        <p className="mt-2">© {new Date().getFullYear()} Complete Controller. All rights reserved.</p>
      </footer>
    </main>
  );
}
