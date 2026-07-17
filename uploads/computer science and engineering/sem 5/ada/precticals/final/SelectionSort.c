//practical 3,Implement Iselection sort with time analysis.
//Bhagat Mehjabin,230450131006

#include<stdio.h> 
#include<sys/time.h> 
int method1(int[],int); 
int main() 
{ 
	int a[100],n,i,t1,t2; 
	printf("Enter The number of elements in Array: "); 
	scanf("%d",&n); 
	printf("Enter the values: "); 
	for(i=0;i<n;i++) 
	{ 
		scanf("%d",&a[i]); 
	} 
	struct timeval tt; 
	struct timezone tz; 
	gettimeofday(&tt,&tz); 
	t1=tt.tv_usec; 	
	method1(a,n); 
	gettimeofday(&tt,&tz); 
	t2=tt.tv_usec; 
	printf("Time taken by Selection sort = %d \n",t2-t1); 
	return 1; 
} 
int method1(int a[],int n) 
{ 
	int i,j,temp,min; 
	for(i=0;i<n-1;i++) 
	{ 
		min=i; 
		for(j=i+1;j<n;j++) 
		{ 
			if(a[j]<a[min]) 
			{ 
				min=j; 
			} 
		} 
		if(min!=i) 
		{ 
			temp=a[min]; 
			a[min]=a[i]; 
			a[i]=temp; 
		} 
	} 
	printf("The sorted Array is: "); 
	for(i=0;i<n;i++) 
	{ 
		printf(" %d ",a[i]); 
	} 
	printf("\n"); 
	return 1; 
}
