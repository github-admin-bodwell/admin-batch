<cfset thegradelist = "IP,I,L,W">
<!--- query the ExtraReportcard field --->
<cfquery name="getSendReportcard" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#" maxrows="1">
select studentid from tblbhsstudent where ExtraReportcard = 'Y' order by studentid
</cfquery>
<!--- Check the time --->
<cfif now() gt parsedatetime("11/04/2026 1:40pm") and now() lt parsedatetime("11/04/2026 2:40pm")>
	<!--- If getSendReportcard query is 0 --->
	<cfif getSendReportcard.recordcount is 0>
		<!--- update Y for ExtraReportcard --->
		<cfquery name="updateSendReportcard" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
		UPDATE       tblBHSStudent
		SET          ExtraReportcard = 'Y'
        FROM         tblBHSStudent INNER JOIN
                     tblBHSHomestay ON tblBHSStudent.StudentID = tblBHSHomestay.StudentID
        WHERE        (tblBHSStudent.CurrentStudent = 'Y') AND (tblBHSStudent.SchoolEmail <> '')
		AND          (NOT (tblBHSHomestay.Quarantine = 'R') OR tblBHSHomestay.Quarantine IS NULL)
		</cfquery>
		<!--- update N for tuition owing --->
		<cfquery name="updateSendReportcard3" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
		UPDATE       tblBHSStudent
		SET          ExtraReportcard = 'N', LoginAllow = 'N'
		FROM         tblBHSOutstanding INNER JOIN
		             tblBHSStudent ON tblBHSOutstanding.StudentID = tblBHSStudent.StudentID
		WHERE        (tblBHSOutstanding.FeeType = 'Tuition') AND (tblBHSOutstanding.Amount > 0) AND (tblBHSOutstanding.StartDate IS NULL OR
		             tblBHSOutstanding.StartDate <= #parsedatetime(dateformat(now(), "yyyy-mm-dd"))#) AND (tblBHSStudent.CurrentStudent = 'Y')
		</cfquery>
	</cfif>
	<!--- End getSendReportcard query is 0 --->
</cfif>
<!--- End check the time --->
<!--- insert the report card into tblBHSSendEmail table --->
<cfif getSendReportcard.recordcount is 1>
<cfset studentid = getSendReportcard.studentid>
<cfquery name="getsem" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select semesterid, startdate, enddate, midcutoffdate from tblbhssemester where currentsemester = 'Y'
</cfquery>
<cfset semesterid = getsem.semesterid>
<cfquery name="getstudentsubject" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select tblbhsstudentsubject.studsubjid from tblbhsstudentsubject, tblbhssubject, tblbhssemester where tblbhsstudentsubject.subjectid = tblbhssubject.subjectid and tblbhssubject.semesterid = tblbhssemester.semesterid and tblbhssemester.semesterid = #semesterid# and tblbhsstudentsubject.studnum = #studentid# order by tblbhsstudentsubject.studsubjid
</cfquery>
<cfoutput query="getstudentsubject">
<cfquery name="updatedata" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhsstudentsubject set mlate = 0, mabsence = 0, mexcuse = 0, flate = 0, fabsence = 0, fexcuse = 0 where studsubjid = #studsubjid#
</cfquery>
</cfoutput>
<cfquery name="getdata" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select tblbhsattendance.studsubjid, tblbhsattendance.lateperiod as late, tblbhsattendance.absenceperiod as absence, tblbhsattendance.excuse as excuse from tblbhsattendance, tblbhsstudentsubject where tblbhsattendance.studsubjid = tblbhsstudentsubject.studsubjid and adate >= #parsedatetime(getsem.startdate)# and adate <= #parsedatetime(getsem.midcutoffdate)# and (lateperiod > 0 or absenceperiod > 0 or excuse > 0) and tblbhsstudentsubject.studnum = #studentid# order by tblbhsattendance.studsubjid
</cfquery>
<cfoutput query="getdata">
<cfquery name="updatedata" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhsstudentsubject set mlate = mlate + #late#, mabsence = mabsence + #absence#, mexcuse = mexcuse + #excuse# where studsubjid = #studsubjid#
</cfquery>
</cfoutput>
<cfquery name="getdata" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select tblbhsattendance.studsubjid, tblbhsattendance.lateperiod as late, tblbhsattendance.absenceperiod as absence, tblbhsattendance.excuse as excuse from tblbhsattendance, tblbhsstudentsubject where tblbhsattendance.studsubjid = tblbhsstudentsubject.studsubjid and adate > #parsedatetime(getsem.midcutoffdate)# and adate <= #parsedatetime(getsem.enddate)# and (lateperiod > 0 or absenceperiod > 0 or excuse > 0) and tblbhsstudentsubject.studnum = #studentid# order by tblbhsattendance.studsubjid
</cfquery>
<cfoutput query="getdata">
<cfquery name="updatedata" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhsstudentsubject set flate = flate + #late#, fabsence = fabsence + #absence#, fexcuse = fexcuse + #excuse# where studsubjid = #studsubjid#
</cfquery>
</cfoutput>
<cfquery name="getstudent" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select tblbhsstudent.* from tblbhsstudent where studentid = '#studentid#'
</cfquery>
<cfquery name="getrpt" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select tblbhssemester.semestername, tblbhssemester.startdate, tblbhssemester.midcutoffdate, tblbhssemester.enddate,
case
when IB_OnlyDes = 'Y' then '2'
when tblbhssubject.subjectname like 'IB Service Learning 8%' then '4'
when left(tblbhssubject.subjectname, 2) = 'IB' then '0'
else '9' end as sortby, tblbhssubject.*, tblbhsstudentsubject.*, tblstaff.firstname, tblstaff.lastname from tblbhsstudentsubject, tblbhssubject, tblbhssemester, tblstaff where tblbhsstudentsubject.subjectid = tblbhssubject.subjectid and tblbhssubject.teacherid = tblstaff.staffid and tblbhssubject.semesterid = tblbhssemester.semesterid and tblbhsstudentsubject.studnum = #studentid# and tblbhssemester.semesterid = #semesterid# and not tblbhssubject.subjectname like 'YYY%'<cfif semesterid is 84><cfif url.term is "Midterm"> and not tblbhssubject.subjectname like 'IB Community Project 9%' and not tblbhssubject.subjectname like 'IB Interdisciplinary Unit%'</cfif></cfif> order by sortby, tblbhssubject.subjectname
</cfquery>
<cfloop query="getrpt">
<cfquery name="updatepattended" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhsstudentsubject set pattended = '#getstudent.currentgrade#' where tblbhsstudentsubject.studsubjid = #getrpt.studsubjid#
</cfquery>
<cfquery name="updatetranscript" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhstranscript set pattended = '#getstudent.currentgrade#', late = #mlate# + #flate#, absence = #mabsence# - #mexcuse# + #fabsence# - #fexcuse# where subjectid = #subjectid# and studnum = #studnum#
</cfquery>
</cfloop>
<cfset gpa = 0><cfset tcredit = 0><cfset soa = 0><cfset aepcount = 0><cfset ibcount = 0>
<cfloop query="getrpt">
<cfif left(subjectname, 3) is "AEP" and aepcount is 0><cfset aepcount = 1></cfif>
<cfif left(subjectname, 2) is "IB" and ibcount is 0><cfset ibcount = 1></cfif>
</cfloop>
<cfsavecontent variable="message">
<cfoutput query="getstudent">
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td width="180"><img src="https://admin.bodwell.edu/bhs/studentimages/<cfif photo is "">bhs.gif<cfelse>#photo#</cfif>" width=100 height=150 alt="" border="0"></td><td align="center" valign="top" width="340"><b><div style="font-size:11pt;">Bodwell High School</div><br>
<i>Strength In Diversity</i></b><br><br>
955 Harbourside Drive<br>
North Vancouver, BC V7P 3S4<br>
Tel: (604)998-1000  Fax: (604)924-5058<br>
http://www.bodwell.edu<br>
email: office@bodwell.edu<br>
</td><td align="center" width="180"><img src="https://admin.bodwell.edu/bhs/images/bhslogo2.jpg" width=110 height=116 alt="" border="0"></td></tr>
<tr><td colspan="2"><b>#ucase(lastname)#, #firstname#<cfif englishname neq ""> (#englishname#)</cfif></b><br><table border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;"><tr><td>Student ##:</td><td>#studentid#</td></tr>
<tr><td align="right">PEN ##:</td><td>#pen#</td></tr></table></td><td align="center" valign="top">Principal: Mr. Housam Hallis<cfif ibcount is 1><br>Middle Years Program<br>Coordinator: Ms. Cathy Lee</cfif></td></tr>
<tr><td colspan="3"><hr size="0.1" width="100%" color="Black"></td></tr>
</table>
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;">
<cfif left(getrpt.pattended, 3) is "AEP"><cfset getrpt.pattended = replace(getrpt.pattended, "AEP", "Academic & English Preparation (AEP)")></cfif>
<tr><td>Program Attended: #getrpt.pattended#</td><td align="right"><b><cfif getrpt.semestername contains "Summer">Summer<cfelseif getrpt.semestername contains "Fall">Fall<cfelseif getrpt.semestername contains "Spring">Spring<cfelseif getrpt.semestername contains "Winter">Winter</cfif> Term: </b>#dateformat(getrpt.startdate, "mmmm yyyy")# - <cfif url.term is "midterm">#dateformat(getrpt.midcutoffdate, "mmmm, yyyy")#<cfelseif url.term is "final">#dateformat(getrpt.enddate, "mmmm, yyyy")#</cfif></td></tr>
<tr><td>Mentor Teacher: #mentor#</td><td align="right"><b><cfif url.term is "midterm">Mid-term<cfelse>Final</cfif> Report Card</b></td></tr>
</table></cfoutput>

<cfif url.term is "Midterm">
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;page-break-after: always;">
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfoutput query="getrpt">
<cfset lperiod = mlate><cfset aperiod = mabsence><cfset eperiod = mexcuse><cfset totalperiods = mtotalperiods>
<cfif aepcount is 1><cfset aepcount = 2>
<tr><td colspan="6">AEP achievement mid-term score explanatory notes:<br>
<table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td valign="top">The student is:&nbsp;</td><td><table border="0" cellspacing="0" cellpadding="1" style="font-size:6pt;border: 1px solid black;border-collapse: collapse;">
<tr><td>1</td><td>&nbsp;&nbsp;not meeting the expectations of the skill area</td></tr>
<tr><td>1.5</td><td>&nbsp;&nbsp;showing minimal progress in the skill area</td></tr>
<tr><td>2</td><td>&nbsp;&nbsp;progressing and demonstrating some improvements in the skill area</td></tr>
<tr><td>2.5</td><td>&nbsp;&nbsp;demonstrating steady improvement in the skill area</td></tr>
<tr><td>3</td><td>&nbsp;&nbsp;just meeting the expectations by demonstrating basic competence in the skill area</td></tr>
<tr><td>3.5</td><td>&nbsp;&nbsp;demonstrating stronger competence in the skill area</td></tr>
<tr><td>4</td><td>&nbsp;&nbsp;exceeding the expectations by demonstrating strong ability in the skill area</td></tr>
</table></td></tr></table></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif ibcount is 1><cfset ibcount = 2>
<tr><td colspan="6"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>International Baccalaureate (IB) Middle Years Program (MYP) Year 3 (grade 8), Year 4 (grade 9) and Year 5 (grade 10) are mainly assessed by four criteria A, B, C and D in each subject group, as listed below. Student is given a score of 1 to 8, with 8 being the highest:</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>1-2 - Student is not meeting the expectations or showing minimal progress in the skill area.</td></tr>
<tr><td>3-4 - Student is progressing and showing steady improvement in the skill area.</td></tr>
<tr><td>5-6 - Student is just meeting the expectations and showing basic competence in the skill area.</td></tr>
<tr><td>7-8 - Student is showing strong competence, meeting, and exceeding the expectations in the skill area.</td></tr></table></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif left(subjectname, 2) is "IB" and subjectname neq "IB Service Learning 8"><cfset ibdisplaydone = 0>
<cfif IB_OnlyDes is "Y">
<tr><td colspan="6" style="font-weight:bold;">#subjectname# (#lastname#, #firstname#)</td></tr>
<tr><td colspan="6">#ib_description#</td></tr>
<cfset ibdisplaydone = 1>
</cfif>
<cfif ibdisplaydone is 0>
<tr><td colspan="6" style="font-weight:bold;">#subjectname# (#lastname#, #firstname#)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Absences: #evaluate(aperiod - eperiod)#&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lates: #lperiod#</td></tr>
<tr><td colspan="5" rowspan="2" style="font-weight:bold;">Description of Learning:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="6">#ib_description#</td></tr>
<tr><td colspan="6"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr style="font-weight:bold;"><td colspan="2">Achievement Scores</td><td align="center" width="65">Criteria<br>Score (1-8)</td><td align="center" width="55">IB<br>Subject<br>Grade</td><td align="center" width="55">Mid-term<br>Mark<br>&nbsp;</td><td align="center" width="55">Mid-term<br>Letter<br>Grade</td></tr>
<tr><td valign="top" width="10">A:&nbsp;</td><td>#ib_a#</td><td align="center"><cfif mreading neq "">#int(mreading)#</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><cfif listfind(thegradelist, ltrgrademidterm) neq 0>#ltrgrademidterm#<cfelse>#ibmgrade#</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><cfif grademidterm gte 0>#grademidterm#%</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><cfif trim(ltrgrademidterm) is "IP" or trim(ltrgrademidterm) is "F">I<cfelse>#ltrgrademidterm#</cfif></td></tr>
<tr><td valign="top">B:&nbsp;</td><td>#ib_b#</td><td align="center"><cfif mwriting neq "">#int(mwriting)#</cfif></td></tr>
<tr><td valign="top">C:&nbsp;</td><td>#ib_c#</td><td align="center"><cfif mspeaking neq "">#int(mspeaking)#</cfif></td></tr>
<cfif ib_d neq ""><tr><td valign="top">D:&nbsp;</td><td>#ib_d#</td><td align="center"><cfif mlistening neq "">#int(mlistening)#</cfif></td></tr></cfif>
</table></td></tr>
<tr><td colspan="5" rowspan="2" style="font-weight:bold;">Teacher's Comment:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="6"><p>#replace(commentmidterm, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
</cfif>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfelse>
<cfif aepcount lte 2><cfset aepcount = 3>
<tr align="center" style="font-weight:bold;"><td align="left" width="250">Course Name</td><td width="220">&nbsp;</td><td>Total</td><td>Total</td><td>Mid-term</td><td>Letter</td></tr>
<tr align="center" style="font-weight:bold;"><td align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Teacher's Name</td><td>&nbsp;</td><td>Absences</td><td>Lates</td><td>Mark</td><td>Grade</td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif subjectname contains "Daily Physical Activity">
<!--- no show for Daily Physical Activity --->
<cfelseif subjectname contains "ZZZ">
<tr align="center"><td align="left" colspan="5" style="font-weight:bold;">#replace(subjectname, "ZZZ", "Co-curricular:")#</td><td><cfif "WLI" contains trim(ltrgrademidterm)>#ltrgrademidterm#</cfif></td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#lastname#, #firstname#</td></tr>
<tr><td colspan="6"><p>#replace(commentmidterm, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfelse>
<tr align="center"><td align="left"<cfif left(subjectname, 3) neq "AEP" and subjectname neq "IB Service Learning 8"> colspan="2"</cfif> style="font-weight:bold;">#replace(subjectname, "ZZZ", "Co-curricular:")#<cfif credit neq 0> (#evaluate(credit * 4)# credits)</cfif></td>
<cfif left(subjectname, 3) is "AEP">
<td><table width="200" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td width="50">Reading</td><td width="50">Writing</td><td width="50">Speaking</td><td width="50">Listening</td></tr>
<tr align="center"><td>#mreading#</td><td>#mwriting#</td><td>#mspeaking#</td><td>#mlistening#</td></tr>
</table></td>
<cfelseif subjectname is "IB Service Learning 8">
<td><table width="200" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td width="50">Mindset</td><td width="50">Progress</td><td width="50">Participation</td><td width="50">Work Habits</td></tr>
<tr align="center" height="11"><td><cfif mreading neq "">#numberformat(mreading, "0.0")#</cfif></td><td><cfif mwriting neq "">#numberformat(mwriting, "0.0")#</cfif></td><td><cfif mspeaking neq "">#numberformat(mspeaking, "0.0")#</cfif></td><td><cfif mlistening neq "">#numberformat(mlistening, "0.0")#</cfif></td></tr>
</table></td>
</cfif><td>#evaluate(aperiod - eperiod)#</td><td>#lperiod#</td><td><!--- Use a 4-credit-equivalent calculation weight for eligible zero-credit courses. ---><cfset calculationCredit = credit><cfif val(credit) eq 0 and val(UseCreditOverride) eq 1><cfset calculationCredit = 1></cfif><cfif trim(ltrgrademidterm) neq "E" and trim(ltrgrademidterm) neq "L" and trim(ltrgrademidterm) neq "N/A" and trim(ltrgrademidterm) neq "NC" and trim(ltrgrademidterm) neq "NM" and trim(ltrgrademidterm) neq "RM" and trim(ltrgrademidterm) neq "W" and grademidterm neq "" and grademidterm neq -1 and left(subjectname, 3) neq "AEP" and left(subjectname, 2) neq "IB" and left(subjectname, 8) neq "Saturday" and subjectname does not contain "Numeracy Assessment" and subjectname does not contain "Literacy Assessment"><cfset soa = soa + grademidterm * calculationCredit * 4><cfset tcredit = tcredit + calculationCredit><cfif trim(ltrgrademidterm) is "A"><cfset gpa = gpa + (calculationCredit * 4)><cfelseif trim(ltrgrademidterm) is "B"><cfset gpa = gpa + (calculationCredit * 3)><cfelseif trim(ltrgrademidterm) is "C+"><cfset gpa = gpa + (calculationCredit * 2.5)><cfelseif trim(ltrgrademidterm) is "C"><cfset gpa = gpa + (calculationCredit * 2)><cfelseif trim(ltrgrademidterm) is "C-"><cfset gpa = gpa + (calculationCredit * 1)></cfif></cfif><cfif left(subjectname, 3) is "AEP">N/A<cfelseif subjectname is "IB Service Learning 8">&nbsp;<cfelseif grademidterm gte 0>#grademidterm#%</cfif></td><td><cfif "WLI" contains trim(ltrgrademidterm)>#ltrgrademidterm#<cfelseif trim(ltrgrademidterm) is "IP" or trim(ltrgrademidterm) is "F">I<cfelseif left(subjectname, 3) is "AEP">N/A<cfelseif subjectname is "IB Service Learning 8">&nbsp;<cfelse>#ltrgrademidterm#</cfif></td></tr>
<tr><td valign="top" style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#lastname#, #firstname#</td></tr>
<tr><td colspan="6"><p>#replace(commentmidterm, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
</cfif>
</cfoutput>
<tr><td>&nbsp;</td></tr>
<tr><td rowspan="6" valign="bottom"></td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<cfoutput><tr><td>&nbsp;</td><td colspan="3">Student Overall Average:</td><td align="center"><cfif soa is 0><cfelse>#round(evaluate(soa / (tcredit * 4)))#% (<cfif round(evaluate(soa / (tcredit * 4))) gte 86>A<cfelseif round(evaluate(soa / (tcredit * 4))) gte 73>B<cfelseif round(evaluate(soa / (tcredit * 4))) gte 67>C+<cfelseif round(evaluate(soa / (tcredit * 4))) gte 60>C<cfelseif round(evaluate(soa / (tcredit * 4))) gte 50>C-<cfelseif round(evaluate(soa / (tcredit * 4))) gte 0>F</cfif>)</cfif></td></tr>
<tr><td>&nbsp;</td><td colspan="3"><cfif getrpt.pattended does not contain "AEP">GPA: </td><td align="center"><cfif tcredit neq 0>#decimalformat(evaluate(gpa / tcredit))#<cfelse>N/A</cfif> </cfif></td></tr>
<tr><td><cfif soa neq 0><cfif int(evaluate(soa / (tcredit * 4))) gte 86>Honour Roll Standing</cfif></cfif>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr></cfoutput>
</table>

<cfelseif url.term is "Final">
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;page-break-after: always;">
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfset numrow = 0><cfset gpa = 0><cfset tcredit = 0><cfset soa = 0><cfset aepcount = 0><cfset ibcount = 0>
<cfloop query="getrpt">
<cfif left(subjectname, 3) is "AEP" and aepcount is 0><cfset aepcount = 1></cfif>
<cfif left(subjectname, 2) is "IB" and ibcount is 0><cfset ibcount = 1></cfif>
</cfloop>
<cfoutput query="getrpt">
<cfset numrow = numrow + 2><cfset lperiod = mlate + flate><cfset aperiod = mabsence + fabsence><cfset eperiod = mexcuse + fexcuse><cfset totalperiods = ftotalperiods>
<cfif aepcount is 1><cfset aepcount = 2>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;"><tr><td colspan="2">AEP achievement mid-term score explanatory notes:</td><td width="34%">AEP achievement final average score:</td></tr>
<tr><td valign="top">The student is:&nbsp;</td><td><table border="0" cellspacing="0" cellpadding="1" style="font-size:6pt;border: 1px solid black;border-collapse: collapse;">
<tr><td>1</td><td>&nbsp;&nbsp;not meeting the expectations of the skill area</td></tr>
<tr><td>1.5</td><td>&nbsp;&nbsp;showing minimal progress in the skill area</td></tr>
<tr><td>2</td><td>&nbsp;&nbsp;progressing and demonstrating some improvements in the skill area</td></tr>
<tr><td>2.5</td><td>&nbsp;&nbsp;demonstrating steady improvement in the skill area</td></tr>
<tr><td>3</td><td>&nbsp;&nbsp;just meeting the expectations by demonstrating basic competence in the skill area</td></tr>
<tr><td>3.5</td><td>&nbsp;&nbsp;demonstrating stronger competence in the skill area</td></tr>
<tr><td>4</td><td>&nbsp;&nbsp;exceeding the expectations by demonstrating strong ability in the skill area</td></tr>
</table></td><td valign="top"><table border="0" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>1-2.89</td><td>: I</td><td width="15">&nbsp;</td><td>2.9-3.49</td><td>: C pass</td><td width="15">&nbsp;</td><td>3.5-3.74</td><td>: B</td><td width="15">&nbsp;</td><td>3.75-4</td><td>: A</td></tr>
</table></td></tr></table></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif ibcount is 1><cfset ibcount = 2>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>International Baccalaureate (IB) Middle Years Program (MYP) Year 3 (grade 8), Year 4 (grade 9) and Year 5 (grade 10) are mainly assessed by four criteria A, B, C and D in each subject group, as listed below. Student is given a score of 1 to 8, with 8 being the highest:</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>1-2 - Student is not meeting the expectations or showing minimal progress in the skill area.</td></tr>
<tr><td>3-4 - Student is progressing and showing steady improvement in the skill area.</td></tr>
<tr><td>5-6 - Student is just meeting the expectations and showing basic competence in the skill area.</td></tr>
<tr><td>7-8 - Student is showing strong competence, meeting, and exceeding the expectations in the skill area.</td></tr></table></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif left(subjectname, 2) is "IB" and subjectname neq "IB Service Learning 8"><cfset ibdisplaydone = 0>
<cfif IB_OnlyDes is "Y">
<tr><td colspan="7" style="font-weight:bold;">#subjectname# (#lastname#, #firstname#)</td></tr>
<tr><td colspan="7">#ib_description#</td></tr>
<cfset ibdisplaydone = 1>
</cfif>
<cfif ibdisplaydone is 0>
<tr><td colspan="7" style="font-weight:bold;">#subjectname# (#lastname#, #firstname#)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Absences: #evaluate(aperiod - eperiod)#&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lates: #lperiod#</td></tr>
<tr><td colspan="6" rowspan="2" style="font-weight:bold;">Description of Learning:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7">#ib_description#</td></tr>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr style="font-weight:bold;"><td colspan="2">Achievement Scores</td><td align="center" width="65">Criteria<br>Score (1-8)</td><td align="center" width="55">IB<br>Subject<br>Grade</td><td align="center" width="55">Final<br>Mark<br>&nbsp;</td><td align="center" width="55">Final<br>Letter<br>Grade</td></tr>
<tr><td valign="top" width="10">A:&nbsp;</td><td>#ib_a#</td><td align="center"><cfif freading neq "">#int(freading)#</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><cfif listfind(thegradelist, ltrgradefinal) neq 0>#ltrgradefinal#<cfelse>#ibfgrade#</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><cfif gradefinal gte 0>#gradefinal#%</cfif></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;">#ltrgradefinal#</td></tr>
<tr><td valign="top">B:&nbsp;</td><td>#ib_b#</td><td align="center"><cfif fwriting neq "">#int(fwriting)#</cfif></td></tr>
<tr><td valign="top">C:&nbsp;</td><td>#ib_c#</td><td align="center"><cfif fspeaking neq "">#int(fspeaking)#</cfif></td></tr>
<cfif ib_d neq ""><tr><td valign="top">D:&nbsp;</td><td>#ib_d#</td><td align="center"><cfif flistening neq "">#int(flistening)#</cfif></td></tr></cfif>
</table></td></tr>
<tr><td colspan="6" rowspan="2" style="font-weight:bold;">Teacher's Comment:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7"><p>#replace(commentfinal, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<cfif subjectname contains "IB Interdisciplinary Unit">
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7">Remark: Please note that assessment of Interdisciplinary Unit is only reported in the final Report Card. It's achievement scores are different from other subjects with only three criteria.</td></tr>
</cfif>
</cfif>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfelse>
<cfif aepcount lte 2><cfset aepcount = 3>
<tr align="center" style="font-weight:bold;"><td align="left" width="260">Course Name</td><td width="260">&nbsp;</td><td width="48">Total</td><td width="48">Total</td><td width="48">Mid-term</td><td width="48">Final</td><td width="48">Final Letter</td></tr>
<tr align="center" style="font-weight:bold;"><td align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Teacher's Name</td><td>&nbsp;</td><td>Absences</td><td>Lates</td><td>Mark</td><td>Mark</td><td>Grade</td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
<cfif subjectname contains "Daily Physical Activity">
<tr align="center"><td align="left" colspan="6" style="font-weight:bold;">#replace(subjectname, "ZZZ", "Co-curricular:")#</td><td>#ltrgradefinal#</td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#lastname#, #firstname#</td><td colspan="6"><p>#replace(commentfinal, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfelseif subjectname contains "ZZZ">
<tr align="center"><td align="left" colspan="4" style="font-weight:bold;">#replace(subjectname, "ZZZ", "Co-curricular:")#</td><td><cfif "WLI" contains trim(ltrgrademidterm)>#ltrgrademidterm#</cfif></td><td></td><td><cfif "WLI" contains trim(ltrgradefinal)>#ltrgradefinal#</cfif></td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#lastname#, #firstname#</td></tr>
<tr><td colspan="7"><p>#replace(commentfinal, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<cfset numrow = numrow - 1>
<cfelse>
<tr align="center"><td align="left"<cfif left(subjectname, 3) neq "AEP" and subjectname neq "IB Service Learning 8"> colspan="2"</cfif> style="font-weight:bold;">#replace(subjectname, "ZZZ", "Co-curricular:")#<cfif credit neq 0> (#evaluate(credit * 4)# credits)</cfif></td>
<cfif left(subjectname, 3) is "AEP">
<td><table width="100%" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td colspan="2">&nbsp;</td><td colspan="2">Reading</td><td colspan="2">Writing</td><td colspan="2">Speaking</td><td colspan="2">Listening</td><td>Final Average<br>Score</td></tr>
<tr align="center"><td>Mid-term</td><td style="font-size:7pt;font-weight:bold;">Final</td><td width="15">#mreading#</td><td style="font-size:7pt;font-weight:bold;" width="15">#freading#</td><td width="15">#mwriting#</td><td style="font-size:7pt;font-weight:bold;" width="15">#fwriting#</td><td width="15">#mspeaking#</td><td style="font-size:7pt;font-weight:bold;" width="15">#fspeaking#</td><td width="15">#mlistening#</td><td style="font-size:7pt;font-weight:bold;" width="15">#flistening#</td><td style="font-size:7pt;font-weight:bold;">#decimalformat(aepgradefinal)#</td></tr>
</table></td>
<cfelseif subjectname is "IB Service Learning 8">
<td><table width="250" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td colspan="2">&nbsp;</td><td colspan="2">Mindset</td><td colspan="2">Progress</td><td colspan="2">Participation</td><td colspan="2">Work Habits</td></tr>
<tr align="center"><td>Mid-term</td><td style="font-size:7pt;font-weight:bold;">Final</td><td><cfif mreading neq "">#numberformat(mreading, "0.0")#</cfif></td><td style="font-size:7pt;font-weight:bold;"><cfif freading neq "">#numberformat(freading, "0.0")#</cfif></td><td><cfif mwriting neq "">#numberformat(mwriting, "0.0")#</cfif></td><td style="font-size:7pt;font-weight:bold;"><cfif fwriting neq "">#numberformat(fwriting, "0.0")#</cfif></td><td><cfif mspeaking neq "">#numberformat(mspeaking, "0.0")#</cfif></td><td style="font-size:7pt;font-weight:bold;"><cfif fspeaking neq "">#numberformat(fspeaking, "0.0")#</cfif></td><td><cfif mlistening neq "">#numberformat(mlistening, "0.0")#</cfif></td><td style="font-size:7pt;font-weight:bold;"><cfif flistening neq "">#numberformat(flistening, "0.0")#</cfif></td></tr>
</table></td>
</cfif><td>#evaluate(aperiod - eperiod)#</td><td>#lperiod#</td><td><cfif "WLI" contains trim(ltrgrademidterm)>#ltrgrademidterm#<cfelseif left(subjectname, 3) is "AEP">N/A<cfelseif subjectname is "IB Service Learning 8">&nbsp;<cfelseif grademidterm gte 0>#grademidterm#%<cfelse>#ltrgrademidterm#</cfif></td><td><!--- Use a 4-credit-equivalent calculation weight for eligible zero-credit courses. ---><cfset calculationCredit = credit><cfif val(credit) eq 0 and val(UseCreditOverride) eq 1><cfset calculationCredit = 1></cfif><cfif trim(ltrgradefinal) neq "E" and trim(ltrgradefinal) neq "L" and trim(ltrgradefinal) neq "N/A" and trim(ltrgradefinal) neq "NC" and trim(ltrgradefinal) neq "NM" and trim(ltrgradefinal) neq "RM" and trim(ltrgradefinal) neq "W" and gradefinal neq "" and gradefinal neq -1 and left(subjectname, 3) neq "AEP" and left(subjectname, 2) neq "IB" and left(subjectname, 8) neq "Saturday" and subjectname does not contain "Numeracy Assessment" and subjectname does not contain "Literacy Assessment"><cfset tcredit = tcredit + calculationCredit><cfif left(subjectname, 3) is "AEP" and aepgradefinal neq ""><cfif aepgradefinal is 4><cfset soa = soa + 95><cfelseif aepgradefinal gte 3.75><cfset soa = soa + 85><cfelseif aepgradefinal gte 3.5><cfset soa = soa + 75><cfelseif aepgradefinal gte 3.25><cfset soa = soa + 65><cfelseif aepgradefinal gte 3><cfset soa = soa + 55><cfelseif aepgradefinal gte 2.75><cfset soa = soa + 45><cfelseif aepgradefinal gte 2.25><cfset soa = soa + 42.5><cfelseif aepgradefinal gte 2><cfset soa = soa + 40><cfelseif aepgradefinal gte 1.75><cfset soa = soa + 35><cfelseif aepgradefinal gte 1.25><cfset soa = soa + 32.5><cfelse><cfset soa = soa + 30></cfif><cfelseif gradefinal gte 0><cfset soa = soa + gradefinal * calculationCredit * 4></cfif><cfif trim(ltrgradefinal) is "A"><cfset gpa = gpa + (calculationCredit * 4)><cfelseif trim(ltrgradefinal) is "B"><cfset gpa = gpa + (calculationCredit * 3)><cfelseif trim(ltrgradefinal) is "C+"><cfset gpa = gpa + (calculationCredit * 2.5)><cfelseif trim(ltrgradefinal) is "C"><cfset gpa = gpa + (calculationCredit * 2)><cfelseif trim(ltrgradefinal) is "C-"><cfset gpa = gpa + (calculationCredit * 1)></cfif></cfif><cfif left(subjectname, 3) is "AEP">#decimalformat(aepgradefinal)#<cfelseif subjectname is "IB Service Learning 8">&nbsp;<cfelseif gradefinal gte 0>#gradefinal#%</cfif></td><td><cfif "WLI" contains trim(ltrgradefinal)>#ltrgradefinal#<cfelseif subjectname is "IB Service Learning 8">&nbsp;<cfelse>#ltrgradefinal#</cfif></td></tr>
<tr><td valign="top" style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;#lastname#, #firstname#</td></tr>
<tr><td colspan="7"><p>#replace(commentfinal, "#chr(10)#", "</p><p>", "all")#</p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
</cfif>
</cfif>
</cfoutput>

<tr><td>&nbsp;</td></tr>
<tr><td rowspan="6" valign="bottom"></td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<cfoutput><tr><td colspan="4" align="right">Student Overall Average:</td><td align="center" colspan="2"><cfif soa is 0><cfelse>#round(evaluate(soa / (tcredit * 4)))#% (<cfif round(evaluate(soa / (tcredit * 4))) gte 86>A<cfelseif round(evaluate(soa / (tcredit * 4))) gte 73>B<cfelseif round(evaluate(soa / (tcredit * 4))) gte 67>C+<cfelseif round(evaluate(soa / (tcredit * 4))) gte 60>C<cfelseif round(evaluate(soa / (tcredit * 4))) gte 50>C-<cfelseif round(evaluate(soa / (tcredit * 4))) gte 0>F</cfif>)</cfif></td></tr>
<tr><td colspan="3">&nbsp;</td><td align="right"><cfif getrpt.pattended does not contain "AEP">GPA: </td><td colspan="2" align="center"><cfif tcredit neq 0>#decimalformat(evaluate(gpa / tcredit))#<cfelse>N/A</cfif> </cfif></td></tr>
<tr><td><cfif soa neq 0><cfif int(evaluate(soa / (tcredit * 4))) gte 86>Honour Roll Standing</cfif></cfif>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr></cfoutput>
</table>
</cfif>
<table width="720" border="1" cellspacing="0" cellpadding="0" style="border: 1px solid black;border-collapse: collapse;">
<tr><td><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td colspan="8" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">Grades are awarded on the following approved B.C. Ministry of Education Scale:</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;A</td><td>: 86 - 100%</td><td>C</td><td>: 60 - 66%</td><td>W</td><td>: Withdrew</td><td>RM</td><td>: Requirements Met</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;B</td><td>: 73 - 85%</td><td>C-</td><td>: 50 - 59%</td><td></td><td></td><td>NM</td><td>: Requirements Not Met</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;C+</td><td>: 67 - 72%</td><cfif url.term is "midterm"><td>I/IP</td><td>: In Progress</td><cfelse><td>F</td><td>: 0 - 49%</td></cfif><td></td><td></td><td>L</td><td>: Left School</td></tr>
<tr><td align="center" colspan="10" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">Bodwell Honour Roll Standing is 86% (A) average or greater in 3 or more courses</td></tr>
</table></td></tr></table>
</cfsavecontent>
<!--- student --->
<cfif getstudent.schoolemail neq "">
<cfquery name="addsendrecord" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
insert into tblsendemail (sendto, sendfrom, sendsubject, sendattach, sendmessage, senddate, schoolid)
values ('#getstudent.schoolemail#', 'no-reply@bodwell.edu', N'Bodwell #url.term# Report Card', '', N'#message#', #now()#, 'ERC')
</cfquery>
</cfif>
<!--- PG1 --->
<cfquery name="getstudent1" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select * from tblbhsstudentcontact where studentid = #studentid# and contacttab = 'PG1' and not emailpersonal = '' and evinternal = 1 and (relationshiptostudent = 'FA' or relationshiptostudent = 'MO')
</cfquery>
<cfif getstudent1.recordcount gt 0>
<cfquery name="addsendrecord2" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
insert into tblsendemail (sendto, sendfrom, sendsubject, sendattach, sendmessage, senddate, schoolid)
values ('#getstudent1.emailpersonal#', 'no-reply@bodwell.edu', N'Bodwell #url.term# Report Card', '', N'#message#', #now()#, 'ER1')
</cfquery>
</cfif>
<!--- PG2 --->
<cfquery name="getstudent2" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
select * from tblbhsstudentcontact where studentid = #studentid# and contacttab = 'PG2' and not emailpersonal = '' and evinternal = 1 and (relationshiptostudent = 'FA' or relationshiptostudent = 'MO')
</cfquery>
<cfif getstudent2.recordcount gt 0>
<cfquery name="addsendrecord3" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
insert into tblsendemail (sendto, sendfrom, sendsubject, sendattach, sendmessage, senddate, schoolid)
values ('#getstudent2.emailpersonal#', 'no-reply@bodwell.edu', N'Bodwell #url.term# Report Card', '', N'#message#', #now()#, 'ER2')
</cfquery>
</cfif>
<cfquery name="getSendReportcard" datasource="#session.dsname#" username="#session.dsnusername#" password="#session.dsnpassword#">
update tblbhsstudent set ExtraReportcard = 'N' where studentid = #studentid#
</cfquery>
</cfif>
<!--- end insert table --->
