<style>


body{
direction: ltr!important;
}

.carousel-caption span{

     font-style: oblique;
    -webkit-text-stroke: 0.69px rgb(140 148 163) !important;
    color: white!important;
    font-weight:Bolder;

}


@media (width:1024px)
{

  #hero-slide .carousel-caption  {
    color:white!important;
    top: 26%!important;
    left: 0px;
    WIDTH: 100%;
    font-size: x-large;}


}


@media (min-width:768px)
{

  #hero-slide .carousel-caption  {
    color:white!important;
    top: 20%!important;
    left: 0px;
    WIDTH: 100%;
    font-size: x-large;}


}

@media screen and (max-width: 480px){

#footer-widget{

   text-align: left!important; 
}
    
#hero-slide .carousel-caption {
    color:white!important;
    background: #9e9e9e2e;
    color: black;
    top: 10%!important;
    bottom: -1px;
    right: 0;
    font-size: 14px;
    left: -82px!important;
    text-align: left!important;


}


.about-desc{

font-size: 14px!important;


}



}


    @media (min-width:1200px) {
   #hero-slide .carousel-caption  {
    top: 26%!important;
    left: 0px;
    WIDTH: 100%;
    FONT-SIZE: xx-large;}}

.carousel-control-prev{display:none!important;}
.carousel-control-next{display:none!important;}


.carousel-indicators{

display:none!important;

}



p.text-white.d-flex.mt-3 {
visibility: hidden;
}


.swiper-slide {display:grid !important;}
.swiper-wrapper{min-width:0 !important;}

:root {
    --bgimage: Front/IMG/
}

[v-cloak]>* {

    display: none;

}

#app{
display:none;
direction: ltr;
}

.container-fluid {
    padding-right: unset;
    padding-left: unset;
    overflow-x: hidden;
}


.gt_switcher-popup:active .gt_white_content{

    display:block;
}

.featured-block {

height: auto;
padding-bottom: 11px;

}

.topic-FRAME #Accordion1{


border-top: 0.2px solid #000;

}


.topic-FRAME .AccordionPanelContent{
border-left: 0.2px solid #000;
background: #feb251;
}




.topic-FRAME .AccordionPanel {
display: flex;
flex-direction: row;

flex-direction: row;
/* align-content: center; */
justify-content: center;
align-items: center;
}


.topic-FRAME .AccordionPanelTab {
border-radius: 87px;
background-color: unset;
border-top: unset;
border-bottom: unset;
width: 624px;
}



.topic-FRAME .AccordionPanelTab:focus-within {
background: unset!important;
}


.topic-FRAME .Accordine-bt:active{ width: 100px;
background-color: unset;
}



.typewriter {
position: absolute !important;
top: 20px!important;
left:10px;
width: 0;
animation: typing 3.5s steps(18) forwards, blink 0.7s infinite;
}
@keyframes typing {
to {
    position:static;
    width:95%;}
}
@keyframes blink {
50% { border-color: transparent; }
}



</style>


@if (@$_GET['MainM_ID'])

     <link href='Front/css/navlinks-min.css' rel="preload" fetchpriority="high" as='style' onload='this.rel="stylesheet"'>

        <link href='Front/css/bootstrap-icons.woff2?30af91bf14e37666a085fb8a161ff36d' rel="preload" fetchpriority="high" type="font/woff2" crossorigin>
          <link href='https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.pgV-E-68K-A.L.W.O/am=AMA/d=0/rs=AN8SPfo2HeflihKMbfgwV84pq3lzEm8ziw/m=el_main_css
' rel="preconnect"  as='style' onload='this.rel="stylesheet"'   crossorigin>
   <link href='https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.pgV-E-68K-A.L.W.O/am=AMA/d=0/rs=AN8SPfo2HeflihKMbfgwV84pq3lzEm8ziw/m=el_main_css' rel="preconnect"  as='style' onload='this.rel="stylesheet"'   crossorigin>
        <link href='https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.pgV-E-68K-A.L.W.O/am=gMA/d=0/rs=AN8SPfpszKJssl6IA0boGClFdsaAZGtXEQ/m=el_main_css' rel="preconnect"  as='style' onload='this.rel="stylesheet"'   crossorigin>
          <link href='https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.pgV-E-68K-A.L.W.O/am=AMA/d=0/rs=AN8SPfo2HeflihKMbfgwV84pq3lzEm8ziw/m=el_main_css'
 rel="preconnect"  as='style' onload='this.rel="stylesheet"'   crossorigin>


@ELSEIF (@$_GET['box_ID'])
    @if (@$_GET['Destinations'])

        <link href='Front/css/boxlinks-min.css' rel="preload"  as='style' fetchpriority="high" onload='this.rel="stylesheet"'>

    @elseif (@$_GET['PURCHASE'])

         <link href="Front/css/boxlinks3-min.css" rel="preload"  as='style' fetchpriority="high" onload='this.rel="stylesheet"'>
    @else
    <link href="Front/css/boxlinks2-min.css" rel="preload"  fetchpriority="high" as='style' onload='this.rel="stylesheet"'>

    @endif
@ELSEIF (@$_GET['Topic_ID '])


     <link href='Front/css/topiclinks-min.css' rel="preload" fetchpriority="high" as='style' onload='this.rel="stylesheet"'>

    @ELSEIF (@$_GET['Reviews'])


      <link href='Front/css/ReviewForm.css' rel="preload" fetchpriority="high"  as='style' onload='this.rel="stylesheet"'>

        <link href="Front/css/boxlinks3-min.css" rel="preload"  fetchpriority="high" as='style' onload='this.rel="stylesheet"'>


@else
    <link href='Front/css/navlinks-min.css' rel="preload"  fetchpriority="high" as='style' onload='this.rel="stylesheet"'>
@endif
