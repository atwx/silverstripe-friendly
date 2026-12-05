<!DOCTYPE html>
<%-- Log in, MFA, lost and change password, log out and permission denied
     (Security controller) of a friendly app: illustration left, form right.
     Replaces the frontdesk kit's Security.ss (module_priority). --%>
<html lang="$FrontdeskLang">
<head>
    <% include Atwx\Friendly\Includes\FriendlyHead %>
    <meta name="robots" content="noindex, nofollow">
    <title>$Title – <% if $FriendlyProduct.ShowTenant && $CurrentTenant %>$CurrentTenant.Title<% else %>$FriendlyProduct.Name<% end_if %></title>
</head>
<body class="fl" data-theme="light" style="--fl-accent: $FriendlyProduct.Accent.ATT">
<% include Atwx\Friendly\Includes\FriendlyHeader %>
<main class="fl-main">
    <div class="fl-hero">
        <% include Atwx\Friendly\Includes\FriendlyArt %>
        <div class="fl-login">
            <%-- The apps of the suite (FrontdeskAppSwitcher show_on_login): this signs in to all of them. --%>
            <% if $FrontdeskSuiteLogos %>
            <ul class="fl-suite-logos">
                <% loop $FrontdeskSuiteLogos %>
                <li><img src="$Logo.ATT" alt="$Title.ATT" title="$Title.ATT" width="32" height="32"></li>
                <% end_loop %>
            </ul>
            <% end_if %>
            <h1 class="fl-title">$Title</h1>
            <% if $FriendlyProduct.ShowTenant && $CurrentTenant %><p class="fl-login__tenant">$CurrentTenant.Title</p><% end_if %>
            <% if $Message %>
            <div role="alert" class="alert $FrontdeskAlertClass($MessageType) mb-4">$Message</div>
            <% end_if %>
            <% if $Content && $Content != $Message %><div class="fl-login__content">$Content</div><% end_if %>
            $Form
            <% if $SilvergateLoginLink %>
                <% if $HasAlternativeLogins %>
                    <div class="mt-3"></div>
                <% else %>
                    <div class="divider"><%t Atwx\SilverstripeFrontdeskKit\Security\FrontdeskSecurityExtension.OR 'or' %></div>
                <% end_if %>
                <a href="$SilvergateLoginLink" class="btn btn-outline w-full fdk-silvergate-login">
                    <%t Atwx\SilverstripeFrontdeskKit\Security\FrontdeskSecurityExtension.SILVERGATE 'Log in via Silvergate' %>
                </a>
            <% end_if %>
        </div>
    </div>
</main>
<% include Atwx\Friendly\Includes\FriendlyFooter %>
</body>
</html>
