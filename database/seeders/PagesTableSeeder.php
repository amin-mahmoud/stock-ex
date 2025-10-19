<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pages')->delete();
        
        \DB::table('pages')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => '{"ar":"Privacy Policy","en":"Privacy Policy"}',
                'slug' => 'privacy-policy',
                'content' => '<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">1. Introduction</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<p><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Purpose of the Privacy Policy</span></p>

<ul>
<li><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Stock Teck&nbsp; is committed to protecting the privacy of its users. This Privacy Policy outlines the types of information collected, how it&#39;s used, shared, and the measures taken to safeguard this information.</span></li>
<li dir="ltr">
<p dir="ltr"><strong><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Scope of the Policy</span></strong></p>
</li>
<li><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Our policy applies to all the users of the website and details the collection, usage, and protection of data</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt">.</span></li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Changes to the Policy</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">We have the right to update this Privacy Policy to reflect changes in our practices. Users will be notified of any substantial edits.</span></p>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">2. Information Collected</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Types of Information Collected</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Personal Information </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">(e.g. name, phone number, email, address)</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Non-personal Information </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">(e.g., device information, usage data)</span></p>
</li>
</ul>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Collection Methods</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Direct Collection: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Information provided by users during website registration or usage.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Indirect Collection </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">(Cookies, Analytics, etc.) for improving services</span></p>
</li>
</ul>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">3. Use of Information</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Purpose of Data Processing</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">We collect this data to enhance user experience, provide personalized services, and improve website functionality.</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Legal Basis for Processing</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Consent is </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Obtained for specific data processing activities</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt">.</span></p>
</li>
</ul>

<p><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Legitimate Interests </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">All the Data will be used in ways that align with user expectations.</span></p>

<p>&nbsp;</p>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">4. Sharing of Information</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Third-Party Sharing</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Limited information may be shared with trusted third parties for service enhancement purposes.</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Service Providers</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">External service providers may access specific data to facilitate website functionality.</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Legal Compliance</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Data may be disclosed if required by law or to protect our legal interests.</span></p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Business Transfers</span></p>
</li>
</ul>

<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">In the event of a merger or acquisition, user data may be transferred to the new entity.</span></p>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">5. User Controls and Choices</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Opt-in and Opt-out Mechanisms: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users have the option to control data sharing preferences within their account settings.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Account Settings: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users can manage and update their personal information within the website</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt">.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Location Data Controls: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">The website requests permission for location services, which users can enable or disable.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Communication Preferences: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users can manage communication preferences for notifications and marketing materials.</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">6. Security</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Data Security Measures: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">We employ industry-standard security measures to protect user data</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt">.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">SSL Encryption:</span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt"> All data transmitted between the website and our servers is encrypted.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Access Controls: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Access to user data is restricted to authorized personnel only.</span></p>
</li>
</ul>

<p><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Data Breach Notification:</span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt"> Affected users will be notified promptly</span></p>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">7. User Rights</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Access to Personal Information: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users can request access to their personal data stored by the website.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Correction of Personal Information: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users have the right to update or rectify inaccurate personal information.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Deletion of Personal Information: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">&nbsp;Users can request the deletion of their account</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt"> </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">and associated data.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Restriction of Processing: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users can request limitations on how their data is processed</span><span style="background-color:transparent; color:#374151; font-family:roboto,sans-serif; font-size:12pt">.</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">8. Deleting Account Policy</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Requesting Account Deletion: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Users can request account deletion through the website or by contacting customer support.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Timeframe for Account Deletion: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Accounts will be deleted within 10 days of the request.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Consequences of Account Deletion: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Some information may be retained for legal or operational purposes.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Retention of Certain Information (if applicable)</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">9. Children&#39;s Privacy</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Age Restrictions: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">The website is intended for users above 13.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Parental Consent: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Parental consent is required for users under the age of 13.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">COPPA Compliance (if applicable): </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">The website complies with the Children&#39;s Online Privacy Protection Act.</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">10. International Users</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Data Transfer and Processing: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Data collected may be transferred and processed internationally.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Compliance with Local Laws: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">The website adheres to relevant local data protection laws.</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">11. Contact Information</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Contact Details for Privacy Concerns: For privacy-related queries, contact&nbsp; Info@squarement.sa</span></p>
</li>
</ul>

<p><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Data Protection Officer (if applicable): </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Appoint a Data Protection Officer if required by law.</span><br />
&nbsp;</p>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">12. Changes to the Privacy Policy</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Notification of Changes:</span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt"> Users will be informed of policy updates through website notifications or email.</span></p>
</li>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Reviewing the Updated Policy:</span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt"> Users are encouraged to periodically review the policy for any alterations.</span></p>
</li>
</ul>

<h3 dir="ltr">&nbsp;</h3>

<h3 dir="ltr"><strong><span style="background-color:transparent; color:#434343; font-family:arial,sans-serif; font-size:13.999999999999998pt">13. Governing Law and Jurisdiction</span></strong></h3>

<p dir="ltr">&nbsp;</p>

<ul>
<li dir="ltr">
<p dir="ltr"><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">Applicable Laws: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">This Privacy Policy is governed by applicable laws.</span></p>
</li>
</ul>

<p><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Jurisdiction for Disputes: </span><span style="background-color:transparent; color:#000000; font-family:times new roman,serif; font-size:12pt">Disputes related to this policy will be resolved in specified jurisdiction</span><span style="background-color:transparent; color:#000000; font-family:arial,sans-serif; font-size:11pt">.</span></p>

<p>&nbsp;</p>
',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}