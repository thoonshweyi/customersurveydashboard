// // $(document).ready(function(){

		// Start Left Side Bar
		$(".sidebarlinks").click(function(){
				$(".sidebarlinks").removeClass("currents");
				$(this).addClass("currents");
		});
		// End Left Side Bar
// // });

// // Start Js Area


// // Start Site Setting
const getsitesettings = document.getElementById("sitesettings");
getsitesettings.addEventListener("click",function(){
	document.body.classList.toggle("show-nav");
});
// // End Site Setting

// // Start Top Sidebar
// // start notify & userlogout

// // start dropdown
// function dropbtn(e){
// 		console.log(e);

// 		e.target.parentElement.nextElementSibling.classList.toggle('show');
// }
// document.getElementById("noticenter").addEventListener("click",function(e){
// 	e.target.parentElement.nextElementSibling.classList.toggle('show');
// });

// // end dropdown

// // end notify & user logout
// // End Top Sidebar




// Start Branch Chart
$.ajax({
    url: '/api/branchesdashboard',
    method: 'GET',
    success:function(data){
        // console.log(data)

        $('#activebranchcount').text(data.activebranches);

    },
    error: function(){
        $('#activebranchcount').text("Error loading data");
    }
});
//  End Branch Chart

// Start User Chart
$.ajax({
    url: '/api/usersdashboard',
    method: 'GET',
    success:function(data){
        // console.log(data)

        $('#activeusercount').text(data.activeusers);

    },
    error: function(){
        $('#activeusercount').text("Error loading data");
    }
});
// End User Chart

// Start Form Count Chart
$.ajax({
    url: '/api/formsdashboard',
    method: 'GET',
    success:function(data){
        // console.log(data)

        $('#formcount').text(data.totalforms);

    },
    error: function(){
        $('#formcount').text("Error loading data");
    }
});
// End Form Count Chart


// Start Form Responder Chart
$.ajax({
    url: '/api/respondersdashboard',
    method: 'GET',
    success:function(data){
        // console.log(data)

        $('#respondercount').text(data.totalresponders);

    },
    error: function(){
        $('#respondercount').text("Error loading data");
    }
});
// End Form Responder Chart



// Start Form Chart
	$.ajax({
		url: '/api/formsmaindashboard',
		method: 'GET',
		success:function(data){
			console.log(data);
			let html = '';

			if(data.length > 0){
				$.each(data,function(idx,data){

                let reportURL = (data.total_links != 1) ? `/surveyresponsesdashboard/${data.id}` : `/surveyresponses/?branch_id=7&form_id=${data.id}` ;
				html += `
                    <tr>
                        <td>${++idx}</td>
                        <td><div class="form-title-cell"><strong>${data.title}</strong><small>Published: 04 Nov 2026</small></div></td>
                        <td>${data.user.name}</td>
                        <td><span class="response-badge blue">${data.total_responses}</span></td>
                        <td><strong class="today-count">${data.today_responses}</strong></td>
                        <td class="text-center"><button type="button" class="btn btn-sm form-action blue" title="View report" onClick="window.location.href= '${reportURL}'"><i class="fas fa-chart-pie"></i></button></td>
                    </tr>
				`;

				});
			}else{
				html += `
					<li class="list-group-item text-muted">No form available.</li>
				`;
			}
			

			$('#formchart').html(html);

		},
		error:function(){
			$('#formchart').html('<span class="text-danger">Failed to load forms data.<span>')
		}
	});
// End Form Chart


// Start Posts Chart
$.ajax({
    url: '/api/surveyresponsesgetdashboarddata',
    method: 'GET',
    success:function(data){
        console.log(data);

        let html = '';
        $.each(data,function(idx,surveyresponse){
            
        
            html += `
                <div class="recent-item">
                    <span class="recent-icon"><i class="fas fa-user"></i></span>
                    <div class="recent-main"><strong>${surveyresponse.responder}</strong><small>${surveyresponse.form}</small><span><i class="fas fa-map-marker-alt"></i> ${surveyresponse.branch}</span></div>
                    <time>${surveyresponse.created_at}</time>
                </div>                
            `;

        });

        $('#survey-response-chart').html(html);

    },
    error:function(){
        $('#survey-response-chart').html('<span class="text-danger">Failed to load recent survey response data.<span>')
    }
});
// End Posts Chart




const footer = document.getElementById('footer');
const content = document.getElementById('contentarea');

function setFooterPadding() {
  const footerHeight = footer.offsetHeight;
  content.style.setProperty('--footer-height', `${footerHeight}px`);
}
