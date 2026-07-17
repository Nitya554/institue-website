#include<stdio.h> 
#include<conio.h> 
void quicksort(int a[],int low,int high) 
{ 
	int i, j, pivot, temp; 
	if(low<high) 
	{ 
 pivot=low; 
 i=low; 
 j=high; 
 while(i<j) 
 { 
 while((a[i]<=a[pivot])&&(i<high)) 
 i++; 
 while(a[j]>a[pivot]) 
 j--; 
 if(i<j) 
 { 
 temp=a[i]; 
 a[i]=a[j]; 
 a[j]=temp; 
 } 
 } 
 temp=a[pivot]; 
 a[pivot]=a[j]; 
 a[j]=temp; 
  
 quicksort(a,low,j-1); // left subarray 
 quicksort(a,j+1,high); // right subarray 
 } 
} 
int main() 
{ 
 int i, n, a[10]; 
 printf("Enter no. of element: "); 
 scanf("%d",&n); 
 printf("Enter %d integers\n", n); 
 for (i = 0; i < n; i++) 
 scanf("%d", &a[i]); 
 quicksort(a,0,n-1); 
 printf("Order of Sorted elements: "); 
 for(i=0;i<n;i++) 
 printf(" %d",a[i]); 
 return 0; 
}
